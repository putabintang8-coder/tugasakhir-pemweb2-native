<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\{HeaderUtils, StreamedResponse};

class ArchiveFileController
{
    public function preview(Archive $archive): StreamedResponse
    {
        return $this->serve($archive, true);
    }

    public function download(Archive $archive, ?int $version = null): StreamedResponse
    {
        return $this->serve($archive, false, $version);
    }

    private function serve(Archive $archive, bool $preview, ?int $version = null): StreamedResponse
    {
        $file = $version === null ? $archive->currentFile()->firstOrFail() : $archive->files()->where('version_no', $version)->firstOrFail();
        abort_if($preview && !$file->canPreview(), 415);
        $disk = Storage::disk();
        abort_unless($disk->exists($file->storage_path), 404);
        $stream = $disk->readStream($file->storage_path);
        abort_unless(is_resource($stream), 404);

        $name = preg_replace('~[\x00-\x1f\x7f/\\\\]~', '_', $file->file_name);
        $fallback = preg_replace('~[^a-zA-Z0-9._ -]~', '_', Str::ascii($name)) ?: 'berkas';
        $disposition = HeaderUtils::makeDisposition($preview ? 'inline' : 'attachment', $name, $fallback);
        $archive->recordActivity($preview ? 'view' : 'download', auth()->user(), [
            'source' => $preview ? 'preview' : 'download', 'file_id' => $file->id, 'version_no' => $file->version_no,
        ]);
        return response()->stream(function () use ($stream) {
            try {
                fpassthru($stream);
            } finally {
                fclose($stream);
            }
        }, 200, [
            'Content-Type' => $file->mime_type, 'Content-Disposition' => $disposition,
            'Content-Length' => (string) $file->size_bytes, 'Cache-Control' => 'private, no-store',
            "Content-Security-Policy" => "script-src 'none'; base-uri 'none'; form-action 'none'; frame-ancestors 'self'",
            'X-Content-Type-Options' => 'nosniff', 'Referrer-Policy' => 'no-referrer',
        ]);
    }
}
