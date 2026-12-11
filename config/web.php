<?php

use Ingressos\Compartilhado\Infraestrutura\Router;

Router::get('/', 'HomeController@index');
Router::get('/saude/{id}', 'HealthController@index');
Router::get('/eventos', 'Ingressos\Catalogo\Aplicacao\ListarEventos@index');
Router::get('/eventos/{id}', 'Ingressos\Catalogo\Aplicacao\MostrarEvento@index');
