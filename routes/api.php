<?php
declare(strict_types=1);

/** @var \App\Core\Router $router */

$router->get('/api/v1/me', 'ApiController@me', ['Auth']);
$router->get('/api/v1/secretarias', 'ApiController@secretarias', ['Auth']);
$router->get('/api/v1/secretarias/{id}/setores', 'ApiController@setoresBySecretaria', ['Auth']);
$router->get('/api/v1/setores/{id}/unidades', 'ApiController@unidadesBySetor', ['Auth']);
$router->get('/api/v1/categorias', 'ApiController@categorias', ['Auth']);
$router->get('/api/v1/categorias/{id}/subcategorias', 'ApiController@subcategoriasByCategoria', ['Auth']);
$router->post('/api/v1/categorias/sugerir', 'ApiController@suggestCategoria', ['CSRF', 'Auth']);

$router->get('/api/v1/demandas', 'ApiController@demandas', ['Auth']);
$router->get('/api/v1/demandas/{id}', 'ApiController@demanda', ['Auth']);
$router->get('/api/v1/setores/{id}/tecnicos', 'ApiController@tecnicosBySetor', ['Auth']);
$router->get('/api/v1/secretarias/{id}/tecnicos', 'ApiController@tecnicosBySecretaria', ['Auth']);

$router->get('/api/v1/dashboard', 'ApiController@dashboard', ['Auth', 'Role:PREFEITO,ADMINISTRADOR,GESTOR']);
$router->get('/api/v1/notifications', 'ApiController@notifications', ['Auth']);
