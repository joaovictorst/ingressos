<?php declare(strict_types=1);

use Ingressos\Bootstrap;
use Ingressos\Request;

require_once __DIR__ . '/../vendor/autoload.php';

$kernel = Bootstrap::createKernel(
    getenv('APP_VERSAO') ?: 'desconhecida',
    static function (\Throwable $exception): void {
        error_log((string) $exception);
    }
);

$kernel->handle(Request::capture($_SERVER))->send();
