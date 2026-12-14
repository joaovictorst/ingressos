<?php

declare(strict_types=1);

namespace Ingressos\Testes;

use Ingressos\Compartilhado\Infraestrutura\ResultRoute;
use Ingressos\Response;
use PHPUnit\Framework\TestCase;

class ResponseTest extends TestCase
{
    public function test_rota_encontrada_com_body_retorna_200(): void
    {
        $result = new ResultRoute(200, null, [], []);

        $response = Response::fromResult($result, '{"nome":"Show de Rock"}');

        self::assertSame(200, $response->getStatus());
    }

    public function test_rota_nao_encontrada_retorna_404(): void
    {
        $result = new ResultRoute(404, null, [], []);

        $response = Response::fromResult($result, null);

        self::assertSame(404, $response->getStatus());
    }

    public function test_body_null_mesmo_com_rota_200_retorna_404(): void
    {
        $result = new ResultRoute(200, null, [], []);

        $response = Response::fromResult($result, null);

        self::assertSame(404, $response->getStatus());
    }

    public function test_metodo_nao_permitido_retorna_405(): void
    {
        $result = new ResultRoute(405, null, [], ['GET']);

        $response = Response::fromResult($result, null);

        self::assertSame(405, $response->getStatus());
    }
}
