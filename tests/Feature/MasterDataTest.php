<?php

namespace Tests\Feature;

use App\Models\{AuditLog, Classification, RetentionSchedule, Role, Unit, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['archive.seed_password' => Str::random(20)]);
        $this->seed();
    }

    private function signIn(string $role): User
    {
        $user = User::whereEmail($role.'@arsip.test')->firstOrFail();
        $this->actingAs($user);
        return $user;
    }

    public static function modules(): array
    {
        return [
            ['organization', Unit::class, 'super_admin'], ['accounts', User::class, 'super_admin'],
            ['classification', Classification::class, 'arsiparis'], ['retention', RetentionSchedule::class, 'arsiparis'],
        ];
    }

    #[DataProvider('modules')]
    public function test_all_master_routes_enforce_role(string $section, string $model, string $allowed): void
    {
        $record = $model::firstOrFail();
        foreach (['super_admin', 'arsiparis', 'staf', 'pimpinan'] as $role) {
            if ($role === $allowed) {
                continue;
            }
            $this->signIn($role);
            $this->get(route($section))->assertForbidden();
            $this->get(route($section.'.create'))->assertForbidden();
            $this->get(route($section.'.edit', $record))->assertForbidden();
            $this->post(route($section.'.store'))->assertForbidden();
            $this->put(route($section.'.update', $record))->assertForbidden();
            $this->delete(route($section.'.destroy', $record))->assertForbidden();
        }
    }

    public static function trees(): array
    {
        return [['organization', Unit::class, 'super_admin'], ['classification', Classification::class, 'arsiparis']];
    }

    #[DataProvider('trees')]
    public function test_hierarchy_crud_cycles_and_references(string $section, string $model, string $role): void
    {
        $this->signIn($role);
        $this->get(route($section.'.create'))->assertOk()->assertSee('induk');
        $root = $model::whereNull('parent_id')->firstOrFail();
        $values = ['name' => 'Dokumentasi', 'code' => 'DOK', 'parent_id' => $root->id];
        if ($section === 'classification') {
            $values['retention_schedule_id'] = RetentionSchedule::firstOrFail()->id;
        }
        $this->post(route($section.'.store'), $values)->assertSessionHasNoErrors()->assertRedirect(route($section));
        $child = $model::whereCode('DOK')->sole();
        $this->get(route($section.'.edit', $child))->assertOk()->assertSee('Dokumentasi');
        $grandchild = $model::factory()->create(['parent_id' => $child->id]);
        $this->get(route($section))->assertOk()->assertSee('Dokumentasi');
        foreach ([$child, $grandchild] as $invalid) {
            $this->put(route($section.'.update', $child), [...$values, 'parent_id' => $invalid->id])->assertSessionHasErrors('parent_id');
            $this->assertEquals($root->id, $child->fresh()->parent_id);
        }
        $this->post(route($section.'.store'), $values)->assertSessionHasErrors('code');
        $this->delete(route($section.'.destroy', $child))->assertSessionHasErrors('record');
        $this->put(route($section.'.update', $child), [...$values, 'name' => 'Unit baru', 'parent_id' => null])->assertSessionHasNoErrors();
        $this->assertNull($child->fresh()->parent_id);
        $this->delete(route($section.'.destroy', $grandchild))->assertSessionHasNoErrors();
        $this->delete(route($section.'.destroy', $child))->assertSessionHasNoErrors();
        $this->assertModelMissing($child);
    }

    public function test_schedule_crud_with_disposition_and_integrity(): void
    {
        $this->signIn('arsiparis');
        $this->get(route('retention.create'))->assertOk()->assertSee('Masa aktif');
        $values = ['name' => 'Surat perjalanan', 'active_years' => 1, 'inactive_years' => 2, 'final_disposition' => 'permanen', 'notes' => 'Contoh'];
        $this->post(route('retention.store'), [...$values, 'active_years' => -1, 'final_disposition' => 'x'])->assertSessionHasErrors(['active_years', 'final_disposition']);
        $this->post(route('retention.store'), $values)->assertSessionHasNoErrors();
        $schedule = RetentionSchedule::whereName($values['name'])->sole();
        $this->get(route('retention.edit', $schedule))->assertOk()->assertSee('Contoh');
        $this->put(route('retention.update', $schedule), [...$values, 'active_years' => 0])->assertSessionHasNoErrors();
        $this->assertEquals(0, $schedule->fresh()->active_years);
        $classification = Classification::factory()->create(['retention_schedule_id' => $schedule->id]);
        $this->delete(route('retention.destroy', $schedule))->assertSessionHasErrors('record');
        $classification->update(['retention_schedule_id' => null]);
        $this->delete(route('retention.destroy', $schedule))->assertSessionHasNoErrors();
        $this->assertModelMissing($schedule);
    }

    public function test_account_role_password_and_activation_lifecycle(): void
    {
        $this->signIn('super_admin');
        $this->get(route('accounts.create'))->assertOk()->assertSee('Konfirmasi kata sandi');
        $password = Str::random(20);
        $values = ['name' => 'Dewi', 'email' => 'dewi@arsip.test', 'unit_id' => Unit::firstOrFail()->id,
            'role_id' => Role::whereName('staf')->sole()->id, 'is_active' => 1];
        $this->post(route('accounts.store'), $values)->assertSessionHasErrors('password');
        $this->post(route('accounts.store'), $values + ['password' => $password, 'password_confirmation' => $password])->assertSessionHasNoErrors();
        $user = User::whereEmail('dewi@arsip.test')->sole();
        $this->assertTrue(Hash::check($password, $user->password_hash));
        $this->get(route('accounts.edit', $user))->assertOk()->assertSee('Dewi')->assertDontSee($user->password_hash);
        $this->put(route('accounts.update', $user), [...$values, 'role_id' => Role::whereName('pimpinan')->sole()->id, 'is_active' => 0])->assertSessionHasNoErrors();
        $user->refresh();
        $audit = AuditLog::whereAction('update')->sole()->metadata;
        $this->assertTrue($audit['previous_access']['is_active']);
        $this->assertFalse($audit['current_access']['is_active']);
        $this->assertFalse($user->is_active);
        $this->assertSame('pimpinan', $user->role->name);
        $this->assertTrue(Hash::check($password, $user->password_hash));
        $this->delete(route('accounts.destroy', $user))->assertSessionHasNoErrors();
        $this->assertModelMissing($user);
        $this->assertSame(['create', 'update', 'delete'], AuditLog::orderBy('id')->pluck('action')->all());
    }

    public function test_last_active_administrator_is_preserved(): void
    {
        $admin = $this->signIn('super_admin');
        $values = $admin->only('name', 'email', 'unit_id', 'role_id');
        $this->put(route('accounts.update', $admin), $values + ['is_active' => 0])->assertSessionHasErrors('role_id');
        $this->assertTrue($admin->fresh()->is_active);
        $this->delete(route('accounts.destroy', $admin))->assertSessionHasErrors('role_id');
        $this->assertModelExists($admin);
        $this->assertDatabaseCount('audit_logs', 0);
    }
}
