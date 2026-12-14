<?php

declare(strict_types=1);

namespace Ingressos\Compartilhado\Infraestrutura;

class Container
{
    /** @var array<string, callable(): object> $bindings */
    private array $bindings = [];

    public function bind(string $abstract, callable $factory): void
    {
        $this->bindings[$abstract] = $factory;
    }

    public function make(string $abstract): object
    {
        if (!isset($this->bindings[$abstract])) {
            throw new \RuntimeException("Classe {$abstract} não registrada no container");
        }
        return ($this->bindings[$abstract])();
    }
}
