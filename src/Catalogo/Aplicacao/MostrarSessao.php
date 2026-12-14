<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

use Ingressos\Catalogo\Dominio\Eventos;
use Ingressos\Catalogo\Dominio\Sessao;

class MostrarSessao
{
    public function __construct(private Eventos $eventos) {}

    public function executar(int $id): Sessao
    {
        $sessao = $this->eventos->sessao($id);

        if ($sessao === null) {
            throw new \RuntimeException("Sessão {$id} não encontrada");
        }

        return $sessao;
    }
}
