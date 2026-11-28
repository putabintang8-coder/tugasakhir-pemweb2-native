<?php
use Arsip\Core\Database;
use Arsip\Services\LoginService;
use PHPUnit\Framework\TestCase;

final class MySqlLoginTest extends TestCase
{
    public function testSeededLoginAuditAndThrottle(): void
    {
        if (getenv('RUN_MYSQL_TESTS') !== '1') {
            self::markTestSkipped('Jalankan pada basis data MySQL uji dengan RUN_MYSQL_TESTS=1.');
        }
        $db = Database::connect();
        $seed = require dirname(__DIR__).'/database/seeds/Foundation.php';
        $accounts = dirname(__DIR__).'/AKUN-LOKAL.txt';
        self::assertFileExists($accounts, 'Jalankan php bin/seed.php pada database uji terlebih dahulu.');
        $passwords = [];
        foreach (file($accounts, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            [$email,$value] = explode("\t", $line, 2);
            $passwords[$email] = $value;
        }
        $seed($db, $passwords);
        $seed($db, $passwords);
        $service = new LoginService($db);
        $ip = '2001:db8::'.bin2hex(random_bytes(2)).':'.bin2hex(random_bytes(2));
        foreach ($passwords as $email=>$value) {
            [$status,$id] = $service->attempt($email,$value,$ip);
            self::assertSame(200,$status);
            $log = $db->prepare("SELECT COUNT(*) FROM audit_logs WHERE user_id=? AND ip_address=? AND action='login'");
            $log->execute([$id,$ip]);
            self::assertSame(1,(int)$log->fetchColumn());
        }
        for ($i=0; $i<10; $i++) {
            self::assertSame(422,$service->attempt('staf@arsip.test','incorrect',$ip)[0]);
        }
        self::assertSame(429,$service->attempt('staf@arsip.test',$passwords['staf@arsip.test'],$ip)[0]);
    }
}
