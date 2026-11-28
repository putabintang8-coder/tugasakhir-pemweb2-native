<?php
namespace Arsip\Controllers;

use Arsip\Models\ArchiveSummary;
use Arsip\Core\{Auth, Request, Response, View};
use Arsip\Policies\WorkspacePolicy;

final class WorkspaceController
{
    public function __construct(private readonly ?Auth $auth = null) {}

    public function home(Request $request, array $user): Response
    {
        $summary = $this->auth ? (new ArchiveSummary($this->auth->db()))->forUser($user) : ['counts'=>[], 'recent'=>[]];
        return View::workspace('dashboard', 'Beranda', $user, $summary);
    }

    public function profile(Request $request, array $user): Response
    {
        return View::workspace('profile', 'Profil saya', $user);
    }

    public function styleguide(Request $request, array $user): Response
    {
        if (!WorkspacePolicy::allows($user, ['super_admin'])) {
            return View::error(403);
        }
        $page = filter_var($_GET['halaman'] ?? 1, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>2]]) ?: 1;
        return View::workspace('styleguide', 'Panduan komponen', $user, ['demoPage'=>$page]);
    }
}
