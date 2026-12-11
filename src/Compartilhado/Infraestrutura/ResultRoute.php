<?php declare(strict_types=1);

namespace Ingressos\Compartilhado\Infraestrutura;

final readonly class ResultRoute
{
    /** @param array<string, string> $params @param string[] $allowedMethods */
    public function __construct(
        public int $stats,
        public ?array $action,
        public array $params,
        public array $allowedMethods,
    ) {}
}
