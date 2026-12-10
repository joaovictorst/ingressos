<?php declare(strict_types=1);

namespace Ingressos\Testes;

use Ingressos\Response;
use PHPUnit\Framework\TestCase;

class ResponseTest extends TestCase
{
    public function test_handle_com_body_retorna_200(): void
    {
        $response = new Response();
        $result = $response->handle('conteúdo qualquer');

        $this->assertSame(200, $result->getStatus());
    }

    public function test_handle_sem_body_retorna_404(): void
    {
        $response = new Response();
        $result = $response->handle(null);

        $this->assertSame(404, $result->getStatus());
    }
}
