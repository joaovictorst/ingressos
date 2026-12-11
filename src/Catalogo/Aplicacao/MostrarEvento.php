<?php

namespace Ingressos\Catalogo\Aplicacao;

class MostrarEvento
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
    
    public function index(?string $id): array
    {
        if ($id === null || !isset($this->eventos[(int)$id])) {
            return ['error' => 'Evento não encontrado'];
        }
        
        return $this->eventos[(int)$id];
    }
}