<?php declare(strict_types=1);

namespace Ingressos\Compartilhado\Infraestrutura;

final readonly class ResultRoute
{
    /**
     * @param array<int, string>|null $action
     * @param array<string, string> $params
     * @param string[] $allowedMethods
     */
    public function __construct(
        public int $status,
        public ?array $action,
        public array $params,
        public array $allowedMethods,
    ) {}
}
