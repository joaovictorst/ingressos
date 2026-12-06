<?php declare(strict_types=1);

require_once __DIR__ . '/../src/Bootstrap.php';

$kernel = createKernel(
    getenv('APP_VERSAO') ?: 'desconhecida',
    static function (Throwable $exception): void {
        error_log((string) $exception);
    }
);

$kernel->handle(Request::capture($_SERVER))->send();