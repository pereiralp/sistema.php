
<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Páginas públicas
$routes->get('/', 'ConteudoController::index');
$routes->get('home', 'ConteudoController::index');
$routes->get('contato', 'ConteudoController::contato');

// Login e cadastro do Shield
service('auth')->routes($routes);

// Apenas administradores podem gerenciar conteúdos
$routes->group('', [
    'filter' => ['session', 'group:admin']
], static function ($routes) {

    $routes->get('conteudos', 'ConteudoController::listar');

    $routes->get(
        'conteudos/editar/(:num)',
        'ConteudoController::editar/$1'
    );

    $routes->post(
        'conteudos/atualizar/(:num)',
        'ConteudoController::atualizar/$1'
    );
});

// Painel administrativo
$routes->get('admin', 'Admin\Painel::index', [
    'filter' => ['session', 'group:admin'],
]);

// Logout
$routes->post('admin/sair', 'Admin\Painel::logout', [
    'filter' => 'session',
]);
