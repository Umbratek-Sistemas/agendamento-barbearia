<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ---------------------------------------------------------------------
// PUBLICO (agendamento online)
// ---------------------------------------------------------------------
$routes->get('/', 'Agendamento::index');
$routes->get('agendar/horarios', 'Agendamento::horariosDisponiveis');
$routes->post('agendar/confirmar', 'Agendamento::confirmar');
$routes->get('agendamento/sucesso/(:segment)', 'Agendamento::sucesso/$1');

// ---------------------------------------------------------------------
// ADMIN - login (SEM filtro de autenticacao)
// ---------------------------------------------------------------------
$routes->get('admin/login', 'Admin\Auth::login');
$routes->post('admin/login', 'Admin\Auth::autenticar');
$routes->get('admin/sair', 'Admin\Auth::sair');

// ---------------------------------------------------------------------
// ADMIN - area protegida (filtro adminauth)
// ---------------------------------------------------------------------
$routes->group('admin', ['filter' => 'adminauth'], static function (RouteCollection $routes) {
    $routes->get('/', 'Admin\Dashboard::index');

    // Servicos
    $routes->get('servicos', 'Admin\Servicos::index');
    $routes->get('servicos/novo', 'Admin\Servicos::novo');
    $routes->post('servicos/criar', 'Admin\Servicos::criar');
    $routes->get('servicos/editar/(:num)', 'Admin\Servicos::editar/$1');
    $routes->post('servicos/atualizar/(:num)', 'Admin\Servicos::atualizar/$1');
    $routes->post('servicos/excluir/(:num)', 'Admin\Servicos::excluir/$1');
    $routes->post('servicos/status/(:num)', 'Admin\Servicos::alternarStatus/$1');

    // Horarios de funcionamento e bloqueios
    $routes->get('horarios', 'Admin\Horarios::index');
    $routes->post('horarios/salvar', 'Admin\Horarios::salvar');
    $routes->post('horarios/bloquear', 'Admin\Horarios::bloquear');
    $routes->post('horarios/bloqueio/excluir/(:num)', 'Admin\Horarios::removerBloqueio/$1');

    // Agendamentos
    $routes->get('agendamentos', 'Admin\Agendamentos::index');
    $routes->get('agendamentos/ver/(:num)', 'Admin\Agendamentos::visualizar/$1');
    $routes->post('agendamentos/confirmar/(:num)', 'Admin\Agendamentos::confirmar/$1');
    $routes->post('agendamentos/cancelar/(:num)', 'Admin\Agendamentos::cancelar/$1');
    $routes->post('agendamentos/concluir/(:num)', 'Admin\Agendamentos::concluir/$1');
});
