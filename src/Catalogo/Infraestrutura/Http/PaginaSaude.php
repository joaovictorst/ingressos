<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Infraestrutura\Http;

class PaginaSaude
{
    /** @return array{status: string, versao: string} */
    public function handle(): array
    {
        return [
            'status' => 'ok',
            'versao' => getenv('APP_VERSAO') ?: 'versao não informada',
        ];
    }
}