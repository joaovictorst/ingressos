<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Infraestrutura\Http;

class PaginaInicial
{
    /** @return array<string, mixed> */
    public function handle(): array {
        return [
            'message' => 'Bem-vindo à home!',
            'endpoints' => [
                '/eventos' => 'Lista todos os eventos',
                '/eventos/{id}' => 'Mostra detalhes de um evento específico',
            ],
        ];
    }
}