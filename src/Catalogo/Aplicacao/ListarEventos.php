<?php

namespace Ingressos\Catalogo\Aplicacao;

class ListarEventos
{
    public array $eventos = [
        1 => [
            'id' => 1,
            'nome' => 'Evento Exemplo',
            'data' => '2024-06-15',
            'local' => 'Local do Evento',
        ],
        2 => [
            'id' => 2,
            'nome' => 'Outro Evento',
            'data' => '2024-07-20',
            'local' => 'Outro Local',
        ],
        3 => [
            'id' => 3,
            'nome' => 'Terceiro Evento',
            'data' => '2024-08-10',
            'local' => 'Terceiro Local',
        ],
    ];
    
    public function index(): array
    {
        return $this->eventos;
    }
}