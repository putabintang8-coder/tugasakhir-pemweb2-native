<?php
namespace Arsip\Core;

use Arsip\Models\MasterSection;
use Arsip\Policies\WorkspacePolicy;

final class View
{
    public static function page(string $page, string $title, array $data = [], int $status = 200): Response
    {
        extract($data, EXTR_SKIP);
        ob_start();
        try {
            require dirname(__DIR__).'/Views/layouts/base.php';
            return new Response(ob_get_contents(), $status);
        } finally {
            ob_end_clean();
        }
    }

    public static function error(int $status): Response
    {
        $title = [403 => 'Akses ditolak', 404 => 'Halaman tidak ditemukan', 500 => 'Terjadi gangguan pada sistem', 503 => 'Database belum tersedia'][$status];
        return self::page('error', $title, ['code' => $status], $status);
    }

    public static function workspace(string $page, string $title, array $user, array $data = [], int $status = 200): Response
    {
        if (!WorkspacePolicy::allows($user, array_keys(WorkspacePolicy::ROLES))) {
            return View::error(403);
        }
        $nav = [
            'profile'=>['label'=>'Profil saya','href'=>'/profil','icon'=>'accounts'],
        ];
        if (WorkspacePolicy::allows($user, ['super_admin'])) {
            foreach (MasterSection::cases() as $section) {
                $nav[$section->value] = $section->menu();
            }
            $nav['styleguide'] = ['label'=>'Panduan komponen','href'=>'/dev/styleguide','icon'=>'classification'];
        }
        $now = new \DateTimeImmutable('now', new \DateTimeZone('Asia/Jakarta'));
        $week = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        $months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        $data['today'] = $now->format('Y-m-d');
        $data['dateLabel'] = $week[$now->format('w')].', '.$now->format('j').' '.$months[(int)$now->format('n')-1].' '.$now->format('Y');
        return self::page($page, $title, $data + ['user'=>$user,'nav'=>$nav,'role'=>WorkspacePolicy::ROLES[$user['role']]], $status);
    }
}
