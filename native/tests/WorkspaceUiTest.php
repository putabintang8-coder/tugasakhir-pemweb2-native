<?php

use Arsip\Controllers\WorkspaceController;
use Arsip\Core\Request;
use PHPUnit\Framework\TestCase;

final class WorkspaceUiTest extends TestCase
{
    public function testGuideAndNavigationRespectRole(): void
    {
        $controller = new WorkspaceController();
        $request = new Request('GET', '/dev/styleguide', [], '::1');
        foreach (['super_admin', 'staf', 'pimpinan'] as $role) {
            $user = ['is_active'=>1, 'role'=>$role, 'name'=>'Pengguna', 'unit'=>'Umum', 'email'=>'user@example.test'];
            $guide = $controller->styleguide($request, $user);
            $home = $controller->home($request, $user);
            self::assertStringContainsString('href="/profil"', $home->body);
            if ($role === 'super_admin') {
                self::assertSame(200, $guide->status);
                self::assertStringContainsString('data-dialog="demo-delete"', $guide->body);
                self::assertStringContainsString('href="/dev/styleguide"', $home->body);
            } else {
                self::assertSame(403, $guide->status);
                self::assertStringNotContainsString('/dev/styleguide', $home->body);
            }
        }
    }

    public function testGuideControlsHaveLabelsAndUniqueIds(): void
    {
        $user = ['is_active'=>1, 'role'=>'super_admin','name'=>'Demo','unit'=>'Unit','email'=>'demo@example.test'];
        $response = (new WorkspaceController())->styleguide(new Request('GET','/dev/styleguide',[],'::1'), $user);
        $doc = new DOMDocument();
        $doc->loadHTML($response->body, LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new DOMXPath($doc);
        $ids = [];
        foreach ($xpath->query('//*[@id]') as $node) {
            $id = $node->getAttribute('id');
            self::assertArrayNotHasKey($id, $ids);
            $ids[$id] = true;
        }
        foreach ($xpath->query('//label[@for]') as $label) {
            self::assertArrayHasKey($label->getAttribute('for'), $ids);
        }
        foreach ($xpath->query('//*[@data-dialog]') as $trigger) {
            self::assertArrayHasKey($trigger->getAttribute('data-dialog'), $ids);
        }
    }
}
