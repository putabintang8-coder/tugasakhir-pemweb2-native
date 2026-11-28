<?php

namespace Tests\Feature;

use App\Models\{Archive, ArchiveAccess, ArchiveFile, ArchiveTag, AuditLog, Loan, Role, Unit, User};
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{DB, Hash, Notification};
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class FoundationTest extends TestCase
{
    use RefreshDatabase;

    private string $password;

    protected function setUp(): void
    {
        parent::setUp();
        $this->password = Str::random(20);
        config(['archive.seed_password' => $this->password]);
        $this->seed();
    }

    public static function roles(): array
    {
        return [['super_admin', ['organization', 'accounts', 'audit']], ['arsiparis', ['classification', 'retention','loans','disposition']], ['staf', ['workspace','loans']], ['pimpinan', ['overview', 'audit','reports']]];
    }

    #[DataProvider('roles')]
    public function test_seeded_account_can_only_open_its_own_section(string $role, array $allowed): void
    {
        $email = $role.'@arsip.test';
        $this->get('/')->assertRedirect(route('login'));
        $this->get('/masuk')->assertOk()->assertSee('Email instansi');
        $this->post('/masuk', ['email' => $email, 'password' => $this->password])->assertRedirect(route('dashboard'));
        $user = User::whereEmail($email)->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->last_login_at);
        $this->assertDatabaseHas('audit_logs', ['action' => 'login', 'user_id' => $user->id]);
        $home = $this->get('/')->assertOk()->assertSee($user->unit->name);
        foreach (config('archive.sections') as $key => $section) {
            if (in_array($key, $allowed, true)) {
                $home->assertSee($section['label']);
                $this->get(route($key))->assertOk()->assertSee($section['label']);
            } else {
                $home->assertDontSee($section['label']);
                $this->get(route($key))->assertForbidden();
            }
        }
        $this->post('/keluar')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_disabled_account_loses_access_and_cannot_log_in(): void
    {
        $user = User::firstOrFail();
        $this->actingAs($user);
        $user->update(['is_active' => false]);
        $this->get('/')->assertRedirect(route('login'));
        $this->post('/masuk', ['email' => $user->email, 'password' => $this->password])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_invalid_logins_are_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/masuk', ['email' => 'staf@arsip.test', 'password' => 'salah'])->assertSessionHasErrors('email');
        }
        $this->post('/masuk', ['email' => 'staf@arsip.test', 'password' => $this->password])->assertTooManyRequests();
    }

    public function test_reset_link_changes_password_hash_and_expires_after_use(): void
    {
        Notification::fake();
        $user = User::firstOrFail();
        $this->post(route('password.email'), ['email' => $user->email])->assertSessionHas('status');
        $notice = Notification::sent($user, ResetPassword::class)->sole();
        $this->get($notice->toMail($user)->actionUrl)->assertOk()->assertSee($user->email);
        $password = Str::random(24);
        $data = ['email' => $user->email, 'token' => $notice->token, 'password' => $password, 'password_confirmation' => $password];
        $this->post(route('password.update'), $data)->assertRedirect(route('login'));
        $this->assertTrue(Hash::check($password, $user->fresh()->password_hash));
        $this->post(route('password.update'), $data)->assertSessionHasErrors('email');
    }

    public function test_factories_and_archive_relationships(): void
    {
        $file = ArchiveFile::factory()->create();
        $archive = $file->archive;
        $link = ArchiveTag::factory()->for($archive)->create();
        $this->assertTrue($archive->tags()->sole()->is($link->tag));
        $this->assertTrue($file->uploader->uploadedFiles()->sole()->is($file));
        $this->assertTrue(Loan::factory()->create()->borrower->borrowedLoans()->exists());
        $this->assertTrue(ArchiveAccess::factory()->create()->user->accessGrants()->exists());
        $archive->delete();
        $this->assertSoftDeleted($archive);
    }

    public static function invalidTargets(): array
    {
        return [[false], [true]];
    }

    #[DataProvider('invalidTargets')]
    public function test_grant_requires_exactly_one_target(bool $both): void
    {
        $archive = Archive::factory()->create();
        $this->expectException(QueryException::class);
        ArchiveAccess::create(['archive_id' => $archive->id, 'permission' => 'view',
            'unit_id' => $both ? $archive->unit_id : null, 'user_id' => $both ? $archive->created_by : null]);
    }

    public static function mutations(): array
    {
        return [['update'], ['delete']];
    }

    #[DataProvider('mutations')]
    public function test_audit_history_rejects_mutation(string $operation): void
    {
        $log = AuditLog::factory()->create();
        $row = DB::table('audit_logs')->where('id', $log->id);
        $this->expectException(QueryException::class);
        if ($operation === 'delete') {
            $row->delete();
        } else {
            $row->update(['action' => 'update']);
        }
    }

    public function test_private_storage_has_no_file_route(): void
    {
        $this->get('/storage/contoh.pdf')->assertNotFound();
        $this->assertSame(storage_path('app/private'), config('filesystems.disks.private.root'));
    }
}
