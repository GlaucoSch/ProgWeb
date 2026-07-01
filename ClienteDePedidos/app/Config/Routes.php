<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'ClienteController::index');
$routes->get('cardapio', 'ClienteController::produtos', ['filter' => 'auth']);
$routes->get('produtos', 'ProdutoController::index', ['filter' => 'admin:super_admin']);
$routes->get('produtos/novo', 'ProdutoController::novo', ['filter' => 'admin:super_admin']);
$routes->post('produtos/salvar', 'ProdutoController::salvar', ['filter' => 'admin:super_admin']);
$routes->get('produtos/editar/(:num)', 'ProdutoController::editar/$1', ['filter' => 'admin:super_admin']);
$routes->post('produtos/atualizar/(:num)', 'ProdutoController::atualizar/$1', ['filter' => 'admin:super_admin']);
$routes->get('produtos/excluir/(:num)', 'ProdutoController::excluir/$1', ['filter' => 'admin:super_admin']);
$routes->get('carrinho', 'ClienteController::carrinho', ['filter' => 'auth']);
$routes->get('checkout', 'ClienteController::checkout', ['filter' => 'auth']);
$routes->get('pedido/(:num)', 'ClienteController::nota/$1', ['filter' => 'auth']);
$routes->get('consumo', 'ClienteController::consumo', ['filter' => 'auth']);
$routes->get('vendas', 'ClienteController::vendas', ['filter' => 'auth']);
$routes->get('relatorio-totem', 'ClienteController::relatorioTotem', ['filter' => 'auth']);


//rotas para cadastro e login
$routes->get('cadastrar', 'UsuarioController::cadastrar');

$routes->post('salvar_usuario', 'UsuarioController::salvarUsuario');

$routes->get('login', 'UsuarioController::login');

$routes->post('login', 'UsuarioController::autenticar');

$routes->get('logout', 'UsuarioController::logout', ['filter' => 'auth']);
$routes->post('logout', 'UsuarioController::logout', ['filter' => 'auth']);

$routes->get('usuarios', 'UsuarioController::index', ['filter' => 'admin:super_admin']);
$routes->get('usuarios/novo', 'UsuarioController::novo', ['filter' => 'admin:super_admin']);
$routes->post('usuarios/salvar', 'UsuarioController::salvar', ['filter' => 'admin:super_admin']);
$routes->get('usuarios/editar/(:num)', 'UsuarioController::editar/$1', ['filter' => 'auth']);
$routes->post('usuarios/atualizar/(:num)', 'UsuarioController::atualizar/$1', ['filter' => 'auth']);
$routes->get('usuarios/toggle-status/(:num)', 'UsuarioController::toggleStatus/$1', ['filter' => 'admin:super_admin']);
$routes->get('meu-perfil', 'UsuarioController::meuPerfil', ['filter' => 'auth']);
$routes->post('meu-perfil', 'UsuarioController::atualizarMeuPerfil', ['filter' => 'auth']);

$routes->get('recuperar-senha', 'UsuarioController::recuperarSenha');

$routes->post('recuperar-senha', 'UsuarioController::processarRecuperacao');

$routes->get('redefinir-senha/(:any)', 'UsuarioController::redefinirSenha/$1');

$routes->post('redefinir-senha', 'UsuarioController::processarRedefinicao');

    

//Rotas Api

$routes->get('api/status', 'Api\ApiController::api_status');
$routes->get('api/produtos', 'Api\ApiController::get_produtos');
$routes->post('api/checkout', 'Api\ApiController::checkout');
