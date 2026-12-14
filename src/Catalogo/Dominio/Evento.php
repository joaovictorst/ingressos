<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Dominio;

final readonly class Evento
{
    /** @param Sessao[] $sessoes */
    public function __construct(
        public int $id,
        public string $nome,
        public Local $local,
        public array $sessoes,
    ) {}
}
