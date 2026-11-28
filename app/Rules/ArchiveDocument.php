<?php

namespace App\Rules;

use Closure;
use DOMDocument;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;
use ZipArchive;

class ArchiveDocument implements ValidationRule
{
    private const OFFICE = [
        'docx' => ['word/document.xml', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
        'xlsx' => ['xl/workbook.xml', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
    ];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!($value instanceof UploadedFile) || mb_strlen($value->getClientOriginalName()) > 255 || !$this->mime($value)) {
            $fail('Pilih berkas PDF, DOCX, XLSX, JPG, atau PNG dengan isi yang sesuai dan nama maksimal 255 karakter.');
        }
    }

    public function mime(UploadedFile $file): ?string
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file->getPathname());
        $expected = ['pdf' => 'application/pdf', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
        if (isset($expected[$extension])) {
            return $mime === $expected[$extension] ? $mime : null;
        }
        if (!isset(self::OFFICE[$extension])) {
            return null;
        }
        [$part, $type] = self::OFFICE[$extension];
        $zip = new ZipArchive();
        if ($zip->open($file->getPathname(), ZipArchive::RDONLY) !== true) {
            return null;
        }
        try {
            $manifest = $zip->statName('[Content_Types].xml');
            if (!$manifest || $manifest['size'] > 1048576 || $zip->locateName($part) === false) {
                return null;
            }
            $xml = $zip->getFromName('[Content_Types].xml', 1048576);
            $document = new DOMDocument();
            if (!$xml || !@$document->loadXML($xml, LIBXML_NONET) || $document->doctype) {
                return null;
            }
            $namespace = 'http://schemas.openxmlformats.org/package/2006/content-types';
            foreach ($document->getElementsByTagNameNS($namespace, 'Override') as $entry) {
                if ($entry->getAttribute('PartName') === '/'.$part && $entry->getAttribute('ContentType') === $type.'.main+xml') {
                    return $type;
                }
            }
            return null;
        } finally {
            $zip->close();
        }
    }
}
