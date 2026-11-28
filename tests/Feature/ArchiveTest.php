<?php

namespace Tests\Feature;

use App\Models\{Archive, ArchiveFile, AuditLog, Classification, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;
use ZipArchive;

class ArchiveTest extends TestCase
{
    use RefreshDatabase;

    private User $staff;
    private array $values;

    protected function setUp(): void
    {
        parent::setUp();
        config(['archive.seed_password' => Str::random(24)]);
        $this->seed();
        Storage::fake('private');
        $this->staff = User::whereEmail('staf@arsip.test')->sole();
        $this->actingAs($this->staff);
        $this->values = [
            'title' => 'Surat perjalanan', 'description' => 'Perjalanan dinas ke Bandung.',
            'archive_date' => '2024-02-29', 'unit_id' => $this->staff->unit_id,
            'classification_id' => Classification::whereCode('ADM.01')->sole()->id,
            'archive_type' => 'digital', 'confidentiality' => 'rahasia',
        ];
    }

    private function pdf(string $body = 'Pertama'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('surat.pdf', "%PDF-1.4\n".$body."\n%%EOF");
    }

    public function test_digital_upload_replacement_and_metadata_edit(): void
    {
        $this->get(route('archives.create'))->assertOk()->assertSee('multipart/form-data', false);
        $upload = $this->pdf();
        $digest = hash_file('sha256', $upload->getPathname());
        $this->post('/arsip', $this->values + ['file' => $upload, 'status' => 'musnah', 'created_by' => 0])->assertSessionHasNoErrors();
        $archive = Archive::sole();
        $this->assertSame('ADM.01/KEU/2024/0001', $archive->reference_number);
        $this->assertSame('2029-02-28', $archive->retention_end_date->toDateString());
        $this->assertSame('aktif', $archive->status);
        $this->assertEquals($this->staff->id, $archive->created_by);
        $first = $archive->currentFile;
        $this->assertSame($digest, $first->checksum_sha256);
        $this->assertSame('application/pdf', $first->mime_type);
        $this->assertMatchesRegularExpression('~^archives/[0-9a-f-]{36}$~', $first->storage_path);
        Storage::disk('private')->assertExists($first->storage_path);
        $this->get('/storage/'.$first->storage_path)->assertNotFound();
        $this->get(route('archives.show', $archive))->assertOk()->assertSee($first->file_name)->assertSee($digest)
            ->assertSee('Arsip dibuat')->assertDontSee($first->storage_path);
        $this->get(route('archives.edit', $archive))->assertOk()->assertSee($first->file_name);
        $this->put(route('archives.update', $archive), [...$this->values, 'title' => 'Surat disunting'])->assertSessionHasNoErrors();
        $this->assertSame(1, $archive->files()->count());
        $this->put(route('archives.update', $archive), [...$this->values, 'file' => $this->pdf('Pengganti')])->assertSessionHasNoErrors();
        $second = $archive->refresh()->currentFile;
        $this->assertSame(2, $second->version_no);
        $this->assertSame(1, $archive->files()->where('is_current', true)->count());
        $this->assertFalse($first->fresh()->is_current);
        $this->assertNotSame($first->storage_path, $second->storage_path);
        Storage::disk('private')->assertExists([$first->storage_path, $second->storage_path]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'view', 'archive_id' => $archive->id]);
        $this->assertSame(2, AuditLog::whereAction('update')->count());
    }

    public function test_reclassification_preserves_number_and_recalculates_retention(): void
    {
        $this->post('/arsip', $this->values + ['file' => $this->pdf()])->assertSessionHasNoErrors();
        $archive = Archive::sole();
        $reference = $archive->reference_number;
        $this->put(route('archives.update', $archive), [...$this->values, 'archive_date' => '2026-05-01',
            'classification_id' => Classification::whereCode('KEU')->sole()->id])->assertSessionHasNoErrors();
        $archive->refresh();
        $this->assertNull($archive->retention_end_date);
        $this->assertSame($reference, $archive->reference_number);
        $this->post('/arsip', $this->values + ['file' => $this->pdf()])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('archives', ['reference_number' => 'ADM.01/KEU/2024/0002']);
    }

    public function test_physical_archive_retention_and_number_after_soft_delete(): void
    {
        $values = [...$this->values, 'archive_type' => 'fisik', 'classification_id' => Classification::whereCode('ADM')->sole()->id];
        $this->post('/arsip', $values)->assertSessionHasErrors('physical_location');
        $values['physical_location'] = 'Lemari D, rak 3';
        $this->post('/arsip', $values)->assertSessionHasNoErrors();
        $archive = Archive::sole();
        $this->get(route('archives.show', $archive))->assertOk()->assertSee($values['physical_location']);
        $this->assertNull($archive->retention_end_date);
        $this->assertNull($archive->currentFile);
        $this->delete(route('archives.destroy', $archive))->assertForbidden();
        $this->actingAs(User::whereEmail('arsiparis@arsip.test')->sole());
        $this->delete(route('archives.destroy', $archive))->assertRedirect(route('archives.index'));
        $this->assertSoftDeleted($archive);
        $this->assertDatabaseHas('audit_logs', ['action' => 'delete', 'archive_id' => $archive->id]);
        $this->get(route('archives.show', $archive))->assertNotFound();
        $this->post('/arsip', $values)->assertSessionHasNoErrors();
        $this->assertSame('ADM/KEU/2024/0002', Archive::sole()->reference_number);
    }

    public function test_size_contents_and_unit_are_validated_before_writing(): void
    {
        $this->post('/arsip', $this->values)->assertSessionHasErrors('file');
        $fake = UploadedFile::fake()->createWithContent('bukan-pdf.pdf', 'Teks biasa');
        $this->post('/arsip', $this->values + ['file' => $fake])->assertSessionHasErrors('file');
        config(['archive.upload_limit_mb' => 1]);
        $big = UploadedFile::fake()->createWithContent('besar.pdf', "%PDF-1.4\n".str_repeat('a', 1024 * 1024));
        $this->post('/arsip', $this->values + ['file' => $big])->assertSessionHasErrors('file');
        $otherUnit = User::whereEmail('arsiparis@arsip.test')->sole()->unit_id;
        $this->post('/arsip', [...$this->values, 'unit_id' => $otherUnit, 'file' => $this->pdf()])->assertSessionHasErrors('unit_id');
        $this->assertDatabaseCount('archives', 0);
        $this->assertEmpty(Storage::disk('private')->allFiles());
    }

    public static function officeTypes(): array
    {
        return [
            ['docx', 'word/document.xml', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
            ['xlsx', 'xl/workbook.xml', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
        ];
    }

    #[DataProvider('officeTypes')]
    public function test_office_packages_are_identified_by_their_contents(string $ext, string $part, string $mime): void
    {
        $temp = tmpfile();
        $path = stream_get_meta_data($temp)['uri'];
        $zip = new ZipArchive;
        $zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Override PartName="/'.$part.'" ContentType="'.$mime.'.main+xml"/></Types>');
        $zip->addFromString($part, '<?xml version="1.0"?><document/>');
        $zip->close();
        $bytes = file_get_contents($path);
        fclose($temp);
        $wrongExt = $ext === 'xlsx' ? 'docx' : 'xlsx';
        $this->post('/arsip', $this->values + ['file' => UploadedFile::fake()->createWithContent('salah.'.$wrongExt, $bytes)])->assertSessionHasErrors('file');
        $this->post('/arsip', $this->values + ['file' => UploadedFile::fake()->createWithContent('dokumen.'.$ext, $bytes)])->assertSessionHasNoErrors();
        $this->assertSame($mime, ArchiveFile::sole()->mime_type);
    }

    public function test_jpg_and_png_uploads(): void
    {
        foreach (['jpg' => 'image/jpeg', 'png' => 'image/png'] as $extension => $mime) {
            $file = UploadedFile::fake()->image('foto.'.$extension);
            $this->post('/arsip', $this->values + ['file' => $file])->assertSessionHasNoErrors();
            $this->assertDatabaseHas('archive_files', ['mime_type' => $mime]);
        }
    }

    public function test_confidentiality_on_list_detail_and_write_endpoints(): void
    {
        $other = User::whereEmail('arsiparis@arsip.test')->sole();
        $attributes = ['created_by' => $other->id, 'unit_id' => $other->unit_id];
        $secret = Archive::factory()->create($attributes + ['title' => 'Anggaran terbatas', 'confidentiality' => 'rahasia']);
        $internal = Archive::factory()->create($attributes + ['title' => 'Memo internal', 'confidentiality' => 'internal']);
        $public = Archive::factory()->create($attributes + ['title' => 'Pengumuman publik', 'confidentiality' => 'publik']);
        $this->get('/')->assertOk()->assertViewHas('archiveCount', 1)
            ->assertSee($public->title)->assertDontSee($secret->title)->assertDontSee($internal->title);
        $this->get('/arsip')->assertOk()->assertSee($public->title)->assertDontSee($secret->title)->assertDontSee($internal->title);
        $this->get(route('archives.show', $secret))->assertForbidden();
        $this->put(route('archives.update', $public), $this->values)->assertForbidden();
        $grant = $secret->accessGrants()->create(['unit_id' => $this->staff->unit_id, 'permission' => 'view']);
        $this->get('/arsip')->assertOk()->assertSee($secret->title);
        $this->get(route('archives.show', $secret))->assertOk()->assertDontSee('Ubah arsip');
        $secret->update(['unit_id' => $this->staff->unit_id]);
        $this->get(route('archives.edit', $secret))->assertForbidden();
        $grant->update(['permission' => 'edit']);
        $this->get(route('archives.edit', $secret))->assertOk();
        foreach (['super_admin', 'pimpinan'] as $role) {
            $this->actingAs(User::whereEmail($role.'@arsip.test')->sole());
            $this->get('/arsip/tambah')->assertForbidden();
            $this->post('/arsip', $this->values)->assertForbidden();
            $this->get(route('archives.show', $secret))->assertForbidden();
            $this->put(route('archives.update', $public), $this->values)->assertForbidden();
            $this->delete(route('archives.destroy', $public))->assertForbidden();
        }
        $this->get(route('archives.show', $internal))->assertOk();
        $this->actingAs($other);
        $this->get(route('archives.edit', $secret))->assertOk();
    }

    public function test_index_paginates_twenty_visible_archives(): void
    {
        Archive::factory()->count(21)->create(['created_by' => $this->staff->id, 'unit_id' => $this->staff->unit_id,
            'classification_id' => $this->values['classification_id']]);
        $this->get('/arsip')->assertOk()->assertViewHas('archives', fn ($page) => $page->count() === 20 && $page->total() === 21);
        $this->get('/arsip?page=2')->assertOk()->assertViewHas('archives', fn ($page) => $page->count() === 1);
    }

    public function test_failed_write_leaves_prior_version_current_and_removes_staged_upload(): void
    {
        $this->post('/arsip', $this->values + ['file' => $this->pdf()])->assertSessionHasNoErrors();
        $archive = Archive::sole();
        $original = $archive->currentFile;
        AuditLog::creating(function () { throw new \RuntimeException('Gagal mencatat audit'); });
        $this->put(route('archives.update', $archive), [...$this->values, 'title' => 'Belum tersimpan', 'file' => $this->pdf('Versi baru')])->assertServerError();
        $this->assertSame($this->values['title'], $archive->fresh()->title);
        $this->assertTrue($original->fresh()->is_current);
        $this->assertDatabaseCount('archive_files', 1);
        $this->assertSame([$original->storage_path], Storage::disk('private')->allFiles());
    }
}
