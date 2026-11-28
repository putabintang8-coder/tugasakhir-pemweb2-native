<?php

use Arsip\Models\ArchiveSummary;
use PHPUnit\Framework\TestCase;

final class ArchiveSummaryTest extends TestCase
{
    public function testCountsAndLatestRowsHaveTheSameVisibility(): void
    {
        $db = new PDO('sqlite::memory:');
        foreach ([
            'CREATE TABLE archives(id INTEGER, title TEXT, reference_number TEXT, archive_type TEXT, confidentiality TEXT, unit_id INTEGER, created_by INTEGER, deleted_at TEXT, created_at TEXT)',
            'CREATE TABLE units(id INTEGER, name TEXT)',
            'CREATE TABLE archive_access(archive_id INTEGER, user_id INTEGER, unit_id INTEGER)',
            "INSERT INTO units VALUES (1,'Umum'),(2,'Keuangan')",
            "INSERT INTO archive_access VALUES (4,NULL,1)",
        ] as $sql) {
            $db->prepare($sql)->execute();
        }
        $insert = $db->prepare("INSERT INTO archives VALUES (?,?,?,'digital',?,?,9,?,'2026-01-01')");
        foreach (['publik','internal','rahasia','rahasia','publik'] as $i=>$level) {
            $insert->execute([$i+1,'Judul '.$i,'UM/'.$i,$level,2,$i === 4 ? '2026-01-02' : null]);
        }
        $summary = new ArchiveSummary($db);
        foreach (['staf'=>[3,0],'pimpinan'=>[3,1,0],'super_admin'=>[3,2,1,0]] as $role=>$expected) {
            $result = $summary->forUser(['id'=>1,'role'=>$role,'unit_id'=>1]);
            self::assertSame(count($expected),(int)$result['counts']['digital']);
            self::assertSame(array_map(fn ($i)=>'Judul '.$i,$expected),array_column($result['recent'],'title'));
        }
    }
}
