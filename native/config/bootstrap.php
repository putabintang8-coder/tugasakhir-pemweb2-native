<?php
declare(strict_types=1);

require dirname(__DIR__).'/vendor/autoload.php';

$envFile = dirname(__DIR__).'/.env';
$settings = is_file($envFile) ? parse_ini_file($envFile, false, INI_SCANNER_RAW) : [];
if ($settings === false) {
    throw new RuntimeException('Format konfigurasi .env tidak valid.');
}
foreach ($settings as $key => $value) {
    if (getenv($key) === false) {
        putenv($key.'='.$value);
    }
}

function e(string|int|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Partial names are literal identifiers supplied by page templates. */
function component(string $partial, array $props = []): void
{
    if (!preg_match('/^[a-z][a-z-]*$/D', $partial)) {
        throw new InvalidArgumentException('Nama komponen tidak valid.');
    }
    extract($props, EXTR_SKIP);
    require dirname(__DIR__).'/app/Views/components/'.$partial.'.php';
}
