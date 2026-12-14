<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

use Ingressos\Catalogo\Dominio\Evento;
use Ingressos\Catalogo\Dominio\Eventos;

class MostrarEvento
{
    public function __construct(private Eventos $eventos) {}

    public function executar(int $id): Evento
    {
        $evento = $this->eventos->buscar($id);

        if ($evento === null) {
            throw new \RuntimeException("Evento {$id} não encontrado");
        }

        return $evento;
    }
}
