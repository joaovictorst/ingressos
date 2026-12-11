<?php declare(strict_types=1);

namespace Ingressos;

use Ingressos\Compartilhado\Infraestrutura\ResultRoute;

class Kernel {

    /** @param \Closure $onError */
    public function __construct(
        private Response $response,
        private \Closure $onError,
        private string $version
    ) {}

    public function handle(ResultRoute $resultRoute) {
        [$class, $method] = $resultRoute->action;
        $instance = new $class();
        $matches = $resultRoute->params;
        $controllerAction = fn() => $instance->$method(...$matches);
        return json_encode($controllerAction());
    }
}
