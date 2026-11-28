#!/usr/bin/env bash
# Persiapan instalasi lokal Ubuntu/Debian dengan MySQL 8.
set -euo pipefail
cd -- "$(dirname -- "$0")/.."
umask 077

[[ -f .env ]] || cp .env.example .env
if ! php -r 'require "config/bootstrap.php"; exit(getenv("APP_ENV") === "local" ? 0 : 1);'; then
    echo 'Setup ini khusus lingkungan lokal.' >&2
    exit 1
fi

if ! php -r 'require "config/bootstrap.php"; try { Arsip\Core\Database::connect(); } catch (PDOException) { exit(1); }'; then
    # Hanya siapkan layanan sistem untuk konfigurasi lokal bawaan.
    php -r '
        require "config/bootstrap.php";
        foreach (["DB_HOST"=>"127.0.0.1","DB_PORT"=>"3306","DB_NAME"=>"arsip_native","DB_USER"=>"arsip_native","DB_SOCKET"=>""] as $key=>$value) {
            if ((string)getenv($key) !== $value) {
                fwrite(STDERR,"Periksa koneksi MySQL yang Anda atur di .env.\n"); exit(1);
            }
        }
    '
    systemctl is-active --quiet mysql || sudo systemctl start mysql
    # Otorisasi sebelum SQL dikirim melalui stdin.
    sudo -v
    db_secret=$(php -r '
        require "config/bootstrap.php";
        $password = (string)getenv("DB_PASSWORD");
        if ($password === "") {
            $password = bin2hex(random_bytes(24));
            $config = preg_replace("/^DB_PASSWORD=\h*$/m", "DB_PASSWORD=".$password, file_get_contents(".env"), 1, $count);
            if ($count !== 1) { fwrite(STDERR,"Periksa DB_PASSWORD di .env.\n"); exit(1); }
            $file = tempnam(".", ".setup-");
            if (file_put_contents($file,$config) === false || !rename($file,".env")) { exit(1); }
        }
        // Literal SQL ditulis hanya dari himpunan karakter aman.
        if (!preg_match("/^[A-Za-z0-9_.-]+$/D", $password)) {
            fwrite(STDERR,"Konfigurasikan akun MySQL sesuai DB_PASSWORD di .env, lalu ulangi setup.\n"); exit(1);
        }
        echo $password;
    ')
    sudo mysql --protocol=socket <<SQL
CREATE DATABASE IF NOT EXISTS arsip_native CHARACTER SET utf8mb4;
CREATE USER IF NOT EXISTS 'arsip_native'@'localhost' IDENTIFIED BY '${db_secret}';
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, INDEX, REFERENCES ON arsip_native.* TO 'arsip_native'@'localhost';
SQL
    unset db_secret
fi

php bin/migrate.php
php bin/seed.php
echo 'Database siap. Buka kembali /masuk pada server aplikasi native.'
