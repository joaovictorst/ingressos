<?php

declare(strict_types=1);

namespace Ingressos;

class Routes
{
    /** @return array<string, string> */
    public static function routes(string $version): array
    {
        return [
            '/'      => 'home da aplicação INGRESSOS',
            '/saude' => json_encode(['status' => 'ok', 'message' => $version]) ?: 'versão nao confirmada',
        ];
    }
}
