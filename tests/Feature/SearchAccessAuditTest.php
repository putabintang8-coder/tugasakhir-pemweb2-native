<?php

namespace Tests\Feature;

use App\Models\{Archive, ArchiveFile, AuditLog, Classification, Tag, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SearchAccessAuditTest extends TestCase
{
    use RefreshDatabase;

    private User $staff;
    private User $archivist;

    protected function setUp(): void
    {
        parent::setUp();
        config(['archive.seed_password' => Str::random(20)]);
        $this->seed();
        $this->staff = User::whereEmail('staf@arsip.test')->sole();
        $this->archivist = User::whereEmail('arsiparis@arsip.test')->sole();
        Storage::fake('private');
    }

    private function archive(array $values = []): Archive
    {
        return Archive::factory()->create($values + [
            'unit_id' => $this->archivist->unit_id, 'created_by' => $this->archivist->id,
            'classification_id' => Classification::whereCode('ADM.01')->sole()->id,
            'confidentiality' => 'rahasia', 'archive_date' => '2026-11-27',
        ]);
    }

    private function file(Archive $archive, string $mime = 'application/pdf'): ArchiveFile
    {
        $bytes = 'contoh data privat';
        $file = ArchiveFile::factory()->for($archive)->create([
            'file_name' => 'Rincian 100% — instansi.pdf', 'mime_type' => $mime, 'size_bytes' => strlen($bytes),
            'uploaded_by' => $this->archivist->id, 'storage_path' => 'archives/'.Str::uuid(),
        ]);
        Storage::disk('private')->put($file->storage_path, $bytes);
        return $file;
    }

    private function results(array $filters)
    {
        return $this->get(route('archives.index', $filters))->assertOk()->viewData('archives');
    }

    public function test_text_reference_combined_filters_and_visibility(): void
    {
        $this->actingAs($this->staff);
        $match = $this->archive(['title' => 'Rekap perjalanan', 'description' => 'Biaya transportasi',
            'reference_number' => 'ADM.01/SET/2026/0412', 'confidentiality' => 'publik']);
        $tag = Tag::factory()->create(['name' => 'Dinas']);
        $match->tags()->attach($tag);
        $other = $this->archive(['title' => 'Perjalanan lokal', 'archive_date' => '2025-03-04', 'confidentiality' => 'publik']);
        $hidden = $this->archive(['title' => 'Perjalanan terbatas']);
        $hidden->tags()->attach(Tag::factory()->create(['name' => 'Tag khusus rahasia']));
        foreach (['transportasi', 'SET/2026/0412'] as $q) {
            $this->assertSame([$match->id], $this->results(compact('q'))->pluck('id')->all());
        }
        $this->assertEqualsCanonicalizing([$match->id, $other->id], $this->results(['q' => 'perjalanan'])->pluck('id')->all());
        $filters = ['q' => 'perjalanan', 'classification_id' => $match->classification_id, 'unit_id' => $match->unit_id,
            'date_from' => '2026-11-27', 'date_to' => '2026-11-27', 'confidentiality' => 'publik', 'status' => 'aktif', 'tag_id' => $tag->id];
        $this->assertSame([$match->id], $this->results($filters)->pluck('id')->all());
        foreach (['classification_id' => Classification::whereCode('KEU')->sole()->id, 'unit_id' => $this->staff->unit_id,
            'confidentiality' => 'rahasia', 'status' => 'inaktif', 'tag_id' => $tag->id + 100] as $field => $value) {
            $this->assertSame(0, $this->results([...$filters, $field => $value])->total());
        }
        $this->get('/arsip?q=perjalanan')->assertDontSee('Tag khusus rahasia')->assertDontSee($hidden->title);
        $this->assertSame(0, $this->results(['q' => '%_!'])->total());
        $this->get('/arsip?date_to=2026-01-01')->assertOk();
        $this->get('/arsip?date_from=2026-02-01&date_to=2026-01-01')->assertRedirect(route('archives.index'))->assertSessionHasErrors('date_to');
        $this->get('/arsip?q[]=abc')->assertSessionHasErrors('q');
        $match->update(['description' => 'Layanan akomodasi']);
        $this->assertSame(0, $this->results(['q' => 'transportasi'])->total());
        $this->assertSame(1, $this->results(['q' => 'akomodasi'])->total());
        $match->delete();
        $this->assertSame(0, $this->results(['q' => 'akomodasi'])->total());
    }

    public function test_search_pagination_keeps_filters(): void
    {
        $this->actingAs($this->archivist);
        for ($i = 0; $i < 21; $i++) {
            $this->archive(['title' => 'Notulen rapat '.$i]);
        }
        $page = $this->results(['q' => 'notulen', 'status' => 'aktif']);
        $this->assertCount(20, $page);
        $this->assertStringContainsString('q=notulen', $page->nextPageUrl());
        $this->assertStringContainsString('status=aktif', $page->nextPageUrl());
        $this->get($page->nextPageUrl())->assertViewHas('archives', fn ($results) => $results->count() === 1);
    }

    public function test_grant_changes_revocation_and_audit_are_atomic_and_scoped(): void
    {
        $secret = $this->archive();
        $other = $this->archive();
        $set = route('archives.access.store', $secret);
        $this->actingAs($this->staff);
        $this->get(route('archives.access', $secret))->assertForbidden();
        $this->post($set, ['user_id' => $this->staff->id, 'permission' => 'edit'])->assertForbidden();
        $this->actingAs($this->archivist);
        $this->get(route('archives.access', $secret))->assertOk();
        $this->post($set, ['permission' => 'view'])->assertSessionHasErrors(['user_id', 'unit_id']);
        $target = ['user_id' => $this->staff->id, 'unit_id' => null];
        $this->post($set, [...$target, 'unit_id' => $this->staff->unit_id, 'permission' => 'edit'])->assertSessionHasErrors('user_id');
        $this->post($set, $target + ['permission' => 'view'])->assertSessionHasNoErrors();
        $this->post($set, $target + ['permission' => 'view'])->assertSessionHasNoErrors();
        $this->assertSame(1, AuditLog::whereAction('permission_change')->count());
        $this->post($set, $target + ['permission' => 'download'])->assertSessionHasNoErrors();
        $grant = $secret->accessGrants()->sole();
        $this->assertSame('download', $grant->permission);
        $this->delete(route('archives.access.destroy', [$other, $grant]))->assertNotFound();
        $this->assertModelExists($grant);
        $this->delete(route('archives.access.destroy', [$secret, $grant]))->assertRedirect(route('archives.access', $secret));
        $this->assertModelMissing($grant);
        $events = AuditLog::whereAction('permission_change')->orderBy('id')->get();
        $this->assertCount(3, $events);
        $this->assertSame(['view'], $events[1]->metadata['previous']);
        $this->assertNull($events[2]->metadata['permission']);
        $this->actingAs($this->staff);
        $this->get(route('archives.show', $secret))->assertForbidden();
    }

    public function test_failed_audit_write_preserves_existing_grant(): void
    {
        $secret = $this->archive();
        $grant = $secret->accessGrants()->create(['user_id' => $this->staff->id, 'permission' => 'view']);
        AuditLog::creating(function () { throw new \RuntimeException('Gagal mencatat perubahan izin'); });
        $this->actingAs($this->archivist)->post(route('archives.access.store', $secret), [
            'user_id' => $this->staff->id, 'permission' => 'edit',
        ])->assertServerError();
        $this->assertModelExists($grant);
        $this->assertSame('view', $secret->accessGrants()->sole()->permission);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public static function previewable(): array
    {
        return [['application/pdf'], ['image/jpeg'], ['image/png']];
    }

    #[DataProvider('previewable')]
    public function test_preview_download_bytes_headers_and_audit(string $mime): void
    {
        $archive = $this->archive();
        $file = $this->file($archive, $mime);
        $preview = route('archives.preview', $archive);
        $download = route('archives.download', $archive);
        $this->get($preview)->assertRedirect(route('login'));
        $this->actingAs($this->staff);
        $this->get($preview)->assertForbidden();
        $grant = $archive->accessGrants()->create(['unit_id' => $this->staff->unit_id, 'permission' => 'view']);
        $this->get($download)->assertForbidden();
        $response = $this->get($preview)->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('Content-Type', $mime);
        $this->assertStringStartsWith('inline;', $response->headers->get('Content-Disposition'));
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->assertSame('contoh data privat', $response->streamedContent());
        $this->assertSame('preview', AuditLog::whereAction('view')->sole()->metadata['source']);
        $grant->update(['permission' => 'download']);
        $response = $this->get($download)->assertOk();
        $this->assertStringStartsWith('attachment;', $response->headers->get('Content-Disposition'));
        $this->assertSame('contoh data privat', $response->streamedContent());
        $this->assertEquals($file->id, AuditLog::whereAction('download')->sole()->metadata['file_id']);
        $grant->delete();
        $this->get($download)->assertForbidden();
        $this->get($preview)->assertForbidden();
        $this->assertDatabaseCount('audit_logs', 2);
    }

    public function test_non_previewable_missing_and_deleted_files(): void
    {
        $this->actingAs($this->archivist);
        $archive = $this->archive();
        $this->get(route('archives.download', $archive))->assertNotFound();
        $file = $this->file($archive, 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $this->get(route('archives.preview', $archive))->assertStatus(415);
        $this->get(route('archives.download', $archive))->assertOk();
        Storage::disk('private')->delete($file->storage_path);
        $this->get(route('archives.download', $archive))->assertNotFound();
        $archive->delete();
        $this->get(route('archives.download', $archive))->assertNotFound();
        $this->assertDatabaseCount('audit_logs', 1);
    }

    public function test_audit_page_role_matrix_and_confidential_archive_reference(): void
    {
        $archive = $this->archive();
        $this->actingAs($this->archivist)->get(route('archives.show', $archive))->assertOk();
        foreach (['staf', 'arsiparis', 'pimpinan', 'super_admin'] as $role) {
            $viewer = User::whereEmail($role.'@arsip.test')->sole();
            $response = $this->actingAs($viewer)->get(route('audit'));
            if (in_array($role, ['staf', 'arsiparis'], true)) {
                $response->assertForbidden();
            } else {
                $response->assertOk()->assertSee('Lihat arsip')->assertSee('Arsip #'.$archive->id)
                    ->assertDontSee($archive->reference_number)->assertDontSee($archive->title);
            }
        }
    }
}
