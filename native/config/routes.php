<?php
use Arsip\Controllers\{SessionController, WorkspaceController};
use Arsip\Core\{Auth, Database, Response, Router};
use Arsip\Policies\WorkspacePolicy;

$auth = new Auth(Database::connect(...));
$router = new Router($auth);
$sessions = new SessionController($auth);
$roles = array_keys(WorkspacePolicy::ROLES);
$router->add('GET', '/', fn () => Response::redirect('/dashboard'));
$router->add('GET', '/masuk', $sessions->form(...));
$router->add('POST', '/masuk', $sessions->login(...));
$router->add('POST', '/keluar', $sessions->logout(...), $roles);
$router->add('GET', '/dashboard', (new WorkspaceController($auth))->home(...), $roles);
$router->add('GET', '/profil', (new WorkspaceController)->profile(...), $roles);
$router->add('GET', '/dev/styleguide', (new WorkspaceController)->styleguide(...), ['super_admin']);
$registerMaster = require __DIR__.'/master-routes.php';
$registerMaster($router,$auth);
return $router;
