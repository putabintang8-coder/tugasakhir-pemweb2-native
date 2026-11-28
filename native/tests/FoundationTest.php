<?php
use Arsip\Core\{Auth, Csrf, Request, Response, Router, Validator, View};
use Arsip\Controllers\WorkspaceController;
use Arsip\Policies\WorkspacePolicy;
use PHPUnit\Framework\TestCase;

final class FoundationTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
    }

    public function testPublicLoginAndAnonymousDashboard(): void
    {
        $router = require dirname(__DIR__).'/config/routes.php';
        $login = $router->dispatch(new Request('GET','/masuk',[],'::1'));
        self::assertSame(200, $login->status);
        self::assertStringContainsString(e(Csrf::token()), $login->body);
        $dashboard = $router->dispatch(new Request('GET','/dashboard',[],'::1'));
        self::assertSame('/masuk', $dashboard->headers['Location']);
        self::assertSame(404, $router->dispatch(new Request('GET','/hilang',[],'::1'))->status);
    }

    public function testCsrfAndValidationPrecedeCredentialLookup(): void
    {
        $router = require dirname(__DIR__).'/config/routes.php';
        self::assertSame(403, $router->dispatch(new Request('POST','/masuk',[],'::1'))->status);
        $response = $router->dispatch(new Request('POST','/masuk',['_token'=>Csrf::token(),'email'=>['bad']],'::1'));
        self::assertSame(422, $response->status);
        self::assertStringContainsString('Masukkan alamat email yang valid.', $response->body);
        self::assertSame([], Validator::login(new Request('POST','/', ['email'=>'staf@arsip.test','password'=>'example'],'::1')));
    }

    public function testDynamicParameterAndMethod(): void
    {
        $router = new Router(new Auth(fn () => throw new LogicException()));
        $router->add('GET','/contoh/{id}',fn ($request, $user, $params) => new Response($params['id']));
        self::assertSame('42',$router->dispatch(new Request('GET','/contoh/42',[],'::1'))->body);
        self::assertSame(404,$router->dispatch(new Request('POST','/contoh/42',[],'::1'))->status);
    }

    public function testRoleMiddlewareReloadsCurrentRoleAndActiveFlag(): void
    {
        $db = new PDO('sqlite::memory:', options:[PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
        foreach (['CREATE TABLE roles(id INTEGER,name TEXT)','CREATE TABLE units(id INTEGER,name TEXT)',
            'CREATE TABLE users(id INTEGER,name TEXT,email TEXT,is_active INTEGER,role_id INTEGER,unit_id INTEGER)',
            "INSERT INTO roles VALUES (1,'staf'),(2,'super_admin')","INSERT INTO units VALUES (1,'Umum')",
            "INSERT INTO users VALUES (1,'Nama','nama@arsip.test',1,1,1)"] as $sql) {
            $db->prepare($sql)->execute();
        }
        $_SESSION['user_id'] = 1;
        $router = new Router(new Auth(fn () => $db));
        $router->add('GET','/petugas',(new WorkspaceController)->home(...),['super_admin']);
        $request = new Request('GET','/petugas',[],'::1');
        self::assertSame(403,$router->dispatch($request)->status);
        $db->prepare('UPDATE users SET role_id=2')->execute();
        self::assertStringContainsString('Super Admin',$router->dispatch($request)->body);
        $db->prepare('UPDATE users SET is_active=0')->execute();
        self::assertSame('/masuk',$router->dispatch($request)->headers['Location']);
    }

    public function testAllDocumentedRolesAndSafeOutput(): void
    {
        foreach (['staf','pimpinan','super_admin'] as $role) {
            $user = ['is_active'=>1,'role'=>$role,'name'=>'<Admin>','unit'=>'Umum','email'=>'user@example.test'];
            self::assertTrue(WorkspacePolicy::allows($user, array_keys(WorkspacePolicy::ROLES)));
            $page = (new WorkspaceController)->home(new Request('GET','/dashboard',[],'::1'),$user);
            self::assertStringContainsString('&lt;Admin&gt;', $page->body);
        }
        self::assertSame(500,View::error(500)->status);
    }
}
