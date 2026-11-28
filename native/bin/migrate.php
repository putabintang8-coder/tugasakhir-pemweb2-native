<?php
use Arsip\Core\Database;

require dirname(__DIR__).'/config/bootstrap.php';
try {
    $db = Database::connect();
    $lock = $db->prepare("SELECT GET_LOCK(CONCAT('arsip:', LEFT(SHA2(DATABASE(), 256), 48)), 30)");
    $lock->execute();
    if ((int)$lock->fetchColumn() !== 1) {
        throw new RuntimeException('Migrasi lain sedang berlangsung.');
    }
    $db->prepare('CREATE TABLE IF NOT EXISTS schema_migrations (filename VARCHAR(150) PRIMARY KEY, applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB')->execute();
    $seen = $db->prepare('SELECT filename FROM schema_migrations');
    $seen->execute();
    $applied = $seen->fetchAll(PDO::FETCH_COLUMN);
    $record = $db->prepare('INSERT INTO schema_migrations (filename) VALUES (?)');
    foreach (glob(dirname(__DIR__).'/database/migrations/*.sql') as $file) {
        if (in_array(basename($file), $applied, true)) {
            continue;
        }
        $db->prepare(file_get_contents($file))->execute();
        $record->execute([basename($file)]);
        echo basename($file), PHP_EOL;
    }
    echo "Migrasi selesai.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'Migrasi gagal: '.$error->getMessage().PHP_EOL);
    exit(1);
}
