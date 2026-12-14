<?php declare(strict_types=1);

namespace Ingressos;

use Ingressos\Compartilhado\Infraestrutura\Container;
use Ingressos\Compartilhado\Infraestrutura\ResultRoute;

class Kernel
{
    public function __construct(private Container $container) {}

    public function handle(ResultRoute $resultRoute): ?string
    {
        if ($resultRoute->status !== 200 || $resultRoute->action === null) {
            return null;
        }

        [$class, $method] = $resultRoute->action;
        $instance = $this->container->make($class);

        $params = array_map(
            fn(string $v) => ctype_digit($v) ? (int) $v : $v,
            array_values($resultRoute->params)
        );

        try {
            return json_encode($instance->$method(...$params), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '';
        } catch (\RuntimeException) {
            return null;
        }
    }
}
