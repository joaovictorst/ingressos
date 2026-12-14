<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

use Ingressos\Catalogo\Dominio\Evento;
use Ingressos\Catalogo\Dominio\Eventos;

class ListarEventos
{
    public function __construct(private Eventos $eventos) {}

    /** @return Evento[] */
    public function executar(): array
    {
        return $this->eventos->todos();
    }
}
