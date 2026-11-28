<?php

namespace App\Services;

use App\Models\{Archive, User};
use Symfony\Component\Process\Process;
use ZipArchive;

class ArchiveReport
{
    public function rows(User $user): array
    {
        $rows = [];
        foreach (['draft','aktif','inaktif','musnah','permanen'] as $status) {
            $rows[$status] = [ucfirst($status), 0, 0, 0];
        }
        $counts = Archive::visibleTo($user)->selectRaw('status, archive_type, count(*) as total')->groupBy('status','archive_type')->get();
        foreach ($counts as $count) {
            $rows[$count->status][$count->archive_type === 'digital' ? 1 : 2] = (int) $count->total;
            $rows[$count->status][3] += $count->total;
        }
        $rows[] = ['Jumlah', array_sum(array_column($rows,1)), array_sum(array_column($rows,2)), array_sum(array_column($rows,3))];
        return [['Status','Digital','Fisik','Total'], ...array_values($rows)];
    }

    public function pdf(array $rows): string
    {
        // Only fixed labels and aggregate integers enter this single-page table.
        $lines = ["%!PS", "/Helvetica-Bold findfont 18 scalefont setfont", "50 780 moveto (Laporan arsip) show",
            "/Helvetica findfont 11 scalefont setfont", "50 755 moveto (Tanggal ".now('Asia/Jakarta')->format('d/m/Y')." WIB) show"];
        foreach ($rows as $rowIndex => $cells) {
            foreach ($cells as $column => $value) {
                $lines[] = (50 + 120*$column).' '.(710 - 28*$rowIndex)." moveto ($value) show";
            }
        }
        $lines[] = 'showpage';
        $process = new Process(['gs','-q','-dSAFER','-dBATCH','-dNOPAUSE','-sPAPERSIZE=a4','-sDEVICE=pdfwrite','-sOutputFile=-','-']);
        $process->setInput(implode("\n",$lines)."\n")->mustRun();
        return $process->getOutput();
    }

    public function spreadsheet(array $rows): string
    {
        $file = tempnam(sys_get_temp_dir(), 'arsip-xlsx-');
        try {
            $zip = new ZipArchive;
            if ($zip->open($file, ZipArchive::OVERWRITE) !== true) {
                throw new \RuntimeException('Gagal membuat laporan Excel.');
            }
            $ns = 'http://schemas.openxmlformats.org/';
            $rels = $ns.'officeDocument/2006/relationships';
            $sheet = '<worksheet xmlns="'.$ns.'spreadsheetml/2006/main"><cols><col min="1" max="4" width="18" customWidth="1"/></cols><sheetData>';
            foreach ($rows as $cells) {
                $sheet .= '<row>';
                foreach ($cells as $value) {
                    $sheet .= is_int($value) ? "<c><v>$value</v></c>" : '<c t="inlineStr"><is><t>'.e($value).'</t></is></c>';
                }
                $sheet .= '</row>';
            }
            $zip->addFromString('xl/worksheets/sheet1.xml', $sheet.'</sheetData></worksheet>');
            $zip->addFromString('xl/workbook.xml', '<workbook xmlns="'.$ns.'spreadsheetml/2006/main" xmlns:r="'.$rels.'"><sheets><sheet name="Laporan arsip" sheetId="1" r:id="rId1"/></sheets></workbook>');
            foreach (['_rels/.rels'=>['officeDocument','xl/workbook.xml'],'xl/_rels/workbook.xml.rels'=>['worksheet','worksheets/sheet1.xml']] as $path => [$type,$target]) {
                $zip->addFromString($path, '<Relationships xmlns="'.$ns.'package/2006/relationships"><Relationship Id="rId1" Type="'.$rels.'/'.$type.'" Target="'.$target.'"/></Relationships>');
            }
            $zip->addFromString('[Content_Types].xml','<Types xmlns="'.$ns.'package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>');
            $zip->close();
            return file_get_contents($file);
        } finally {
            unlink($file);
        }
    }
}
