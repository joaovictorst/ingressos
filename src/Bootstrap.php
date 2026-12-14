<?php

declare(strict_types=1);

namespace Ingressos;

use Ingressos\Catalogo\Aplicacao\ListarEventos;
use Ingressos\Catalogo\Aplicacao\MostrarEvento;
use Ingressos\Catalogo\Aplicacao\MostrarSessao;
use Ingressos\Catalogo\Infraestrutura\EventosEmMemoria;
use Ingressos\Catalogo\Infraestrutura\Http\PaginaInicial;
use Ingressos\Catalogo\Infraestrutura\Http\PaginaSaude;
use Ingressos\Compartilhado\Infraestrutura\Container;
use Ingressos\Compartilhado\Infraestrutura\Router;

class Bootstrap
{
    public static function run(): void
    {
        self::loadRoutes();

        $container = new Container();
        $container->bind(PaginaInicial::class, fn() => new PaginaInicial());
        $container->bind(PaginaSaude::class, fn() => new PaginaSaude());
        $container->bind(ListarEventos::class, fn() => new ListarEventos(new EventosEmMemoria()));
        $container->bind(MostrarEvento::class, fn() => new MostrarEvento(new EventosEmMemoria()));
        $container->bind(MostrarSessao::class, fn() => new MostrarSessao(new EventosEmMemoria()));

        /** @var array<string, mixed> $server */
        $server  = $_SERVER;
        $request = Request::capture($server);
        $router  = new Router();
        $kernel  = new Kernel($container);

        $result = $router->dispatch($request->getPath(), $request->getMethod());
        $body   = $kernel->handle($result);

        Response::fromResult($result, $body)->send();
    }

    private static function loadRoutes(): void
    {
        require_once dirname(__DIR__) . '/config/web.php';
    }
}
