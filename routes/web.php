<?php
declare(strict_types=1);

/** @var \App\Core\Router $router */

$router->get('/', 'DashboardController@index', ['Auth']);

$router->get('/login', 'AuthController@loginForm');
$router->post('/login', 'AuthController@login', ['CSRF']);
$router->post('/logout', 'AuthController@logout', ['CSRF', 'Auth']);

$router->get('/demandas', 'DemandsController@index', ['Auth']);
$router->get('/demandas/nova', 'DemandsController@create', ['Auth']);
$router->post('/demandas', 'DemandsController@store', ['CSRF', 'Auth']);
$router->get('/demandas/relatorio/pdf', 'PdfController@relatorioPdf', ['Auth']);
$router->get('/demandas/{id}', 'DemandsController@show', ['Auth']);
$router->get('/demandas/{id}/editar', 'DemandsController@edit', ['Auth']);
$router->post('/demandas/{id}/editar', 'DemandsController@update', ['CSRF', 'Auth']);
$router->get('/demandas/{id}/pdf', 'PdfController@demanda', ['Auth']);
$router->get('/demandas/{id}/andamento/pdf', 'PdfController@andamento', ['Auth']);
$router->post('/demandas/{id}/comentarios', 'DemandsController@comment', ['CSRF', 'Auth']);
$router->post('/demandas/{id}/anexos', 'DemandsController@upload', ['CSRF', 'Auth']);
$router->post('/demandas/{id}/prioridade', 'DemandsController@setPriority', ['CSRF', 'Auth', 'Role:SECRETARIO+']);
$router->post('/demandas/{id}/despacho', 'DemandsController@dispatchSecretaria', ['CSRF', 'Auth', 'Role:SECRETARIO+']);
$router->post('/demandas/{id}/atribuir', 'DemandsController@assign', ['CSRF', 'Auth', 'Role:SECRETARIO+']);
$router->post('/demandas/{id}/status', 'DemandsController@changeStatus', ['CSRF', 'Auth']);
$router->post('/demandas/{id}/rotear', 'DemandsController@route', ['CSRF', 'Auth', 'Role:SECRETARIO+']);
$router->post('/demandas/{id}/sla', 'DemandsController@updateSla', ['CSRF', 'Auth', 'Role:SECRETARIO+']);

$router->get('/monitoramento/operadores', 'OperatorStatusController@index', ['Auth', 'Role:SECRETARIO+']);
$router->get('/monitoramento/operadores/acoes', 'OperatorStatusController@actions', ['Auth', 'Role:SECRETARIO+']);
$router->post('/monitoramento/operadores/acoes', 'OperatorStatusController@actions', ['CSRF', 'Auth', 'Role:SECRETARIO+']);

$router->get('/perfil/editar', 'ProfileController@edit', ['Auth']);
$router->post('/perfil/atualizar', 'ProfileController@update', ['CSRF', 'Auth']);

$router->get('/admin/usuarios', 'AdminUsersController@index', ['Auth', 'Role:ADMINISTRADOR']);
$router->get('/admin/usuarios/novo', 'AdminUsersController@create', ['Auth', 'Role:ADMINISTRADOR']);
$router->post('/admin/usuarios', 'AdminUsersController@store', ['CSRF', 'Auth', 'Role:ADMINISTRADOR']);
$router->get('/admin/usuarios/{id}/editar', 'AdminUsersController@edit', ['Auth', 'Role:ADMINISTRADOR']);
$router->post('/admin/usuarios/{id}', 'AdminUsersController@update', ['CSRF', 'Auth', 'Role:ADMINISTRADOR']);
$router->post('/admin/usuarios/{id}/senha', 'AdminUsersController@updatePassword', ['CSRF', 'Auth', 'Role:ADMINISTRADOR']);

$router->get('/admin/secretarias', 'AdminSecretariasController@index', ['Auth', 'Role:ADMINISTRADOR']);
$router->get('/admin/secretarias/novo', 'AdminSecretariasController@create', ['Auth', 'Role:ADMINISTRADOR']);
$router->post('/admin/secretarias', 'AdminSecretariasController@store', ['CSRF', 'Auth', 'Role:ADMINISTRADOR']);
$router->post('/admin/secretarias/{id}', 'AdminSecretariasController@update', ['CSRF', 'Auth', 'Role:ADMINISTRADOR']);

$router->get('/admin/setores', 'AdminSetoresController@index', ['Auth', 'Role:ADMINISTRADOR']);
$router->get('/admin/setores/novo', 'AdminSetoresController@create', ['Auth', 'Role:ADMINISTRADOR']);
$router->post('/admin/setores', 'AdminSetoresController@store', ['CSRF', 'Auth', 'Role:ADMINISTRADOR']);
$router->post('/admin/setores/{id}', 'AdminSetoresController@update', ['CSRF', 'Auth', 'Role:ADMINISTRADOR']);

$router->get('/admin/unidades', 'AdminUnidadesController@index', ['Auth', 'Role:ADMINISTRADOR']);
$router->get('/admin/unidades/novo', 'AdminUnidadesController@create', ['Auth', 'Role:ADMINISTRADOR']);
$router->post('/admin/unidades', 'AdminUnidadesController@store', ['CSRF', 'Auth', 'Role:ADMINISTRADOR']);
$router->post('/admin/unidades/{id}', 'AdminUnidadesController@update', ['CSRF', 'Auth', 'Role:ADMINISTRADOR']);

$router->get('/admin/categorias', 'AdminCategoriasController@index', ['Auth', 'Role:ADMINISTRADOR']);
$router->get('/admin/categorias/novo', 'AdminCategoriasController@create', ['Auth', 'Role:ADMINISTRADOR']);
$router->post('/admin/categorias', 'AdminCategoriasController@store', ['CSRF', 'Auth', 'Role:ADMINISTRADOR']);
$router->post('/admin/categorias/{id}', 'AdminCategoriasController@update', ['CSRF', 'Auth', 'Role:ADMINISTRADOR']);

$router->get('/admin/subcategorias', 'AdminSubcategoriasController@index', ['Auth', 'Role:ADMINISTRADOR']);
$router->get('/admin/subcategorias/novo', 'AdminSubcategoriasController@create', ['Auth', 'Role:ADMINISTRADOR']);
$router->post('/admin/subcategorias', 'AdminSubcategoriasController@store', ['CSRF', 'Auth', 'Role:ADMINISTRADOR']);
$router->post('/admin/subcategorias/{id}', 'AdminSubcategoriasController@update', ['CSRF', 'Auth', 'Role:ADMINISTRADOR']);

$router->get('/admin/sla', 'AdminSlaController@index', ['Auth', 'Role:ADMINISTRADOR']);
$router->get('/admin/sla/novo', 'AdminSlaController@create', ['Auth', 'Role:ADMINISTRADOR']);
$router->post('/admin/sla', 'AdminSlaController@store', ['CSRF', 'Auth', 'Role:ADMINISTRADOR']);
$router->post('/admin/sla/{id}/excluir', 'AdminSlaController@delete', ['CSRF', 'Auth', 'Role:ADMINISTRADOR']);

$router->get('/relatorios/demandas', 'ReportsController@demands', ['Auth', 'Role:SECRETARIO+']);
