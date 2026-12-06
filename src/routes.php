<?php declare(strict_types=1);

function routes(string $version): array
{
    return [
        '/'      => 'home da aplicação INGRESSOS',
        '/saude' => json_encode(['status' => 'ok', 'message' => $version]),
    ];
}