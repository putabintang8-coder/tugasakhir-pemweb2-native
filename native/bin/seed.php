<?php
use Arsip\Core\Database;
use Arsip\Policies\WorkspacePolicy;

require dirname(__DIR__).'/config/bootstrap.php';
try {
    if (getenv('APP_ENV') !== 'local') {
        throw new RuntimeException('Akun contoh hanya tersedia untuk APP_ENV=local.');
    }
    $db = Database::connect();
    umask(0077);
    $file = fopen(dirname(__DIR__).'/AKUN-LOKAL.txt', 'c+');
    if (!$file || !flock($file, LOCK_EX)) {
        throw new RuntimeException('File akun lokal tidak dapat dibuka.');
    }
    $passwords = [];
    foreach (file(dirname(__DIR__).'/AKUN-LOKAL.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        [$email, $password] = explode("\t", $line, 2);
        $passwords[$email] = $password;
    }
    fseek($file, 0, SEEK_END);
    foreach (array_keys(WorkspacePolicy::ROLES) as $role) {
        $email = $role.'@arsip.test';
        if (!isset($passwords[$email])) {
            $query = $db->prepare('SELECT id FROM users WHERE email=?');
            $query->execute([$email]);
            if ($query->fetchColumn()) {
                throw new RuntimeException("Akun $email sudah ada. Pulihkan file kredensial lokal sebelumnya.");
            }
            $passwords[$email] = bin2hex(random_bytes(16));
            $line = $email."\t".$passwords[$email].PHP_EOL;
            if (fwrite($file, $line) !== strlen($line) || !fflush($file)) {
                throw new RuntimeException('Gagal menyimpan kredensial lokal.');
            }
        }
    }
    $seed = require dirname(__DIR__).'/database/seeds/Foundation.php';
    $seed($db, $passwords);
    fclose($file);
    echo "Data contoh siap. Email dan kata sandi tersedia di AKUN-LOKAL.txt.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'Seed gagal: '.$error->getMessage().PHP_EOL);
    exit(1);
}
