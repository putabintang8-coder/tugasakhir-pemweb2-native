<?php
namespace Arsip\Controllers;

use Arsip\Core\{Auth, Request, Response, View};
use Arsip\Models\{MasterRepository, MasterSection};
use Arsip\Policies\WorkspacePolicy;
use Arsip\Services\MasterWriter;
use DomainException;

final readonly class MasterController
{
    public function __construct(private Auth $auth, private MasterSection $section) {}

    public function handle(string $action, Request $request, array $user, array $params): Response
    {
        if (!WorkspacePolicy::allows($user,['super_admin'])) {
            return View::error(403);
        }
        $repo = new MasterRepository($this->auth->db(),$this->section);
        $menu = $this->section->menu();
        $data = ['section'=>$this->section, 'menu'=>$menu, 'activePage'=>$this->section->value];
        if ($action === 'index') {
            $page = filter_var($_GET['halaman'] ?? 1,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]) ?: 1;
            $list = $repo->listing($page);
            $data['current'] = $list['page'];
            $data['notice'] = $_SESSION['master_notice'] ?? null;
            unset($_SESSION['master_notice']);
            return View::workspace('master/index',$menu['label'],$user,$data + $list);
        }
        $id = isset($params['id']) ? filter_var($params['id'],FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]) : null;
        if ($id === false || ($id !== null && !($record = $repo->record($id)))) {
            return View::error(404);
        }
        $record ??= [];
        $status = 200;
        if ($request->method === 'POST') {
            try {
                (new MasterWriter($repo))->change($id,$request->input,$user,$request->ip,$action === 'delete');
                $_SESSION['master_notice'] = $action === 'delete' ? 'Data berhasil dihapus.' : 'Data berhasil disimpan.';
                return Response::redirect($menu['href']);
            } catch (DomainException $error) {
                $data['error'] = $error->getMessage();
                if ($action !== 'delete') {
                    $allowed = ['name','code','email','unit_id','role_id','parent_id','retention_schedule_id','is_active','active_years','inactive_years','final_disposition','notes'];
                    $record = array_filter(array_intersect_key($request->input,array_flip($allowed)), 'is_string') + $record;
                }
                $status = 422;
            }
        }
        $data += ['record'=>$record,'id'=>$id,'options'=>$repo->options($id)];
        return View::workspace('master/form',($id ? 'Ubah ' : 'Tambah ').$menu['item'],$user,$data,$status);
    }
}
