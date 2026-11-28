<?php
use Arsip\Core\{Router, Auth};
use Arsip\Models\MasterSection;
use Arsip\Controllers\MasterController;

return static function (Router $router, Auth $auth): void {
    foreach (MasterSection::cases() as $section) {
        $controller = new MasterController($auth,$section);
        $base = $section->menu()['href'];
        foreach ([
            ['GET','', 'index'], ['GET','/tambah','create'], ['POST','','create'],
            ['GET','/{id}/ubah','edit'], ['POST','/{id}/ubah','edit'], ['POST','/{id}/hapus','delete'],
        ] as [$method,$suffix,$action]) {
            $router->add($method,$base.$suffix,fn ($request,$user,$params) => $controller->handle($action,$request,$user,$params),['super_admin']);
        }
    }
};
