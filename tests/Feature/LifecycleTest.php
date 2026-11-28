<?php

namespace Tests\Feature;

use App\Models\{Archive, ArchiveFile, AuditLog, Classification, Loan, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;
use ZipArchive;

class LifecycleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['archive.seed_password'=>Str::random(24)]);
        $this->seed();
    }

    private function login(string $role): User
    {
        $user = User::whereEmail($role.'@arsip.test')->sole();
        $this->actingAs($user);
        return $user;
    }

    public function test_borrow_approve_handover_overdue_and_return(): void
    {
        $staff = $this->login('staf');
        $archive = Archive::factory()->create(['archive_type'=>'fisik','confidentiality'=>'publik']);
        $this->post(route('loans.store',$archive), ['purpose'=>'Pemeriksaan','due_date'=>now()->addWeek()->toDateString()])->assertSessionHasNoErrors();
        $loan = Loan::sole();
        $url = route('loans.transition',$loan);
        $this->patch($url,['status'=>'disetujui'])->assertForbidden();
        $admin = $this->login('arsiparis');
        $this->patch($url,['status'=>'dipinjam'])->assertSessionHasErrors('status');
        foreach (['disetujui','dipinjam'] as $status) {
            $this->patch($url,compact('status'))->assertSessionHasNoErrors();
            $this->assertSame($status,$loan->fresh()->status);
        }
        $this->delete(route('archives.destroy',$archive))->assertSessionHasErrors();
        $this->travel(8)->days();
        $this->artisan('arsip:perbarui-status')->assertSuccessful();
        $this->assertSame('terlambat',$loan->fresh()->status);
        $this->patch($url,['status'=>'dikembalikan'])->assertSessionHasNoErrors();
        $loan->refresh();
        $this->assertNotNull($loan->returned_at);
        $this->assertEquals($admin->id,$loan->approved_by);
        $this->assertEquals($staff->id,$loan->borrower_id);
        $this->assertFalse($archive->hasOpenLoan());
    }

    public function test_retention_requires_manual_decision_and_supports_reassessment(): void
    {
        $this->login('arsiparis');
        $archive = Archive::factory()->create(['status'=>'aktif','archive_date'=>'2001-01-01','retention_end_date'=>'2006-01-01',
            'classification_id'=>Classification::whereCode('ADM.01')->sole()->id]);
        $this->artisan('arsip:perbarui-status')->assertSuccessful();
        $this->artisan('arsip:perbarui-status')->assertSuccessful();
        $this->assertSame('inaktif',$archive->fresh()->status);
        $this->assertEquals(1,AuditLog::whereAction('retention')->count());
        $this->get(route('disposition'))->assertSee($archive->reference_number);
        $url = route('disposition.store',$archive);
        $this->post($url,['decision'=>'dinilai_kembali','notes'=>'Perlu telaah','next_review_on'=>now()->addMonth()->toDateString()])->assertSessionHasNoErrors();
        $this->get(route('disposition'))->assertDontSee($archive->reference_number);
        $this->post($url,['decision'=>'musnah','notes'=>'Terlalu awal'])->assertStatus(409);
        $this->travel(2)->months();
        $this->login('staf');
        $this->post($url,['decision'=>'musnah','notes'=>'Selesai'])->assertForbidden();
        $this->login('arsiparis');
        $this->post($url,['decision'=>'musnah','notes'=>'Disetujui'])->assertSessionHasNoErrors();
        $this->assertSame('musnah',$archive->fresh()->status);
        $this->assertEquals(2, AuditLog::whereAction('disposition')->count());
    }

    public function test_reports_export_real_files_and_respect_visibility(): void
    {
        $this->login('pimpinan');
        Archive::factory()->create(['confidentiality'=>'publik','status'=>'aktif']);
        Archive::factory()->create(['confidentiality'=>'rahasia','status'=>'aktif']);
        $this->get(route('reports'))->assertViewHas('rows',fn ($rows)=>end($rows)[3]===1);
        $excel = $this->get(route('reports.export','xlsx'))->assertOk()->getContent();
        $temp = tmpfile();
        fwrite($temp,$excel);
        $zip = new ZipArchive;
        $this->assertTrue($zip->open(stream_get_meta_data($temp)['uri']));
        $this->assertStringContainsString('Jumlah',$zip->getFromName('xl/worksheets/sheet1.xml'));
        $zip->close();
        fclose($temp);
        $this->assertStringStartsWith('%PDF-', $this->get(route('reports.export','pdf'))->assertOk()->getContent());
        $this->login('staf');
        $this->get(route('reports.export','xlsx'))->assertForbidden();
    }

    public function test_version_download_scopes_file_to_archive_and_permission(): void
    {
        Storage::fake('private');
        $this->login('arsiparis');
        $archive = Archive::factory()->create(['confidentiality'=>'rahasia']);
        $file = ArchiveFile::factory()->for($archive)->create(['is_current'=>false,'version_no'=>3,'size_bytes'=>3]);
        Storage::disk('private')->put($file->storage_path,'old');
        $url = route('archives.version.download',[$archive,3]);
        $this->assertSame('old',$this->get($url)->assertOk()->streamedContent());
        $other = Archive::factory()->create();
        $this->get(route('archives.version.download',[$other,3]))->assertNotFound();
        $this->login('staf');
        $this->get($url)->assertForbidden();
    }
}
