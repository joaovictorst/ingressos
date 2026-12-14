<?php

use Ingressos\Catalogo\Aplicacao\ListarEventos;
use Ingressos\Catalogo\Aplicacao\MostrarEvento;
use Ingressos\Catalogo\Infraestrutura\Http\PaginaInicial;
use Ingressos\Catalogo\Infraestrutura\Http\PaginaSaude;
use Ingressos\Compartilhado\Infraestrutura\Router;

Router::get('/', PaginaInicial::class . '@handle');
Router::get('/saude', PaginaSaude::class . '@handle');
Router::get('/eventos', ListarEventos::class . '@executar');
Router::get('/eventos/{id}', MostrarEvento::class . '@executar');
