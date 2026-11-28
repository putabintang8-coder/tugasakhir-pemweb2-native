<?php
use Arsip\Core\{Request, Session, View};

require dirname(__DIR__).'/vendor/autoload.php';
try {
    require dirname(__DIR__).'/config/bootstrap.php';
    Session::start();
    $router = require dirname(__DIR__).'/config/routes.php';
    $response = $router->dispatch(Request::capture());
} catch (Throwable $error) {
    error_log($error->__toString().PHP_EOL, 3, dirname(__DIR__).'/storage/logs/app.log');
    $connectionUnavailable = $error instanceof PDOException
        && in_array((int)($error->errorInfo[1] ?? 0), [2002, 2003], true);
    $response = View::error($connectionUnavailable ? 503 : 500);
}
$response->send();
