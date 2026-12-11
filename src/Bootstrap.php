<?php

declare(strict_types=1);

namespace Ingressos;

use Ingressos\Compartilhado\Infraestrutura\Router;

class Bootstrap
{
    public static function run(): void
    {
        self::loadRoutes();

        $router  = new Router();
        $version = getenv('APP_VERSAO') ?: 'desconhecida';
        $kernel  = new Kernel(
            new Response(),
            static fn(\Throwable $e) => error_log((string) $e),
            $version
        );

        $response = new Response();
        $response->handle($kernel->handle(
            $router->dispatch(
                $_SERVER['REQUEST_URI']    ?? '/',
                $_SERVER['REQUEST_METHOD'] ?? 'GET',
            )
        ))->send();
    }

    private static function loadRoutes(): void
    {
        require_once dirname(__DIR__) . '/config/web.php';
    }
}
