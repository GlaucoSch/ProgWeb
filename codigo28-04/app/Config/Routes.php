<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('admin-produtos', 'Home::adminProdutos');

$routes->get('produtos', 'ProdutoController::index');

$routes->get('produtos/novo', 'ProdutoController::novo');

$routes->post('produtos/salvar', 'ProdutoController::salvar');

$routes->get('produtos/editar/(:num)',  'ProdutoController::editar/$1', ['filter' => 'admin:admin']);

$routes->post('produtos/atualizar/(:num)', 'ProdutoController::atualizar/$1', ['filter' => 'admin:admin']);

$routes->get('produtos/excluir/(:num)', 'ProdutoController::excluir/$1', ['filter' => 'admin:admin']);

//rotas para cadastro e login
$routes->get('cadastrar', 'UsuarioController::cadastrar');

$routes->post('salvar_usuario', 'UsuarioController::salvarUsuario');

$routes->get('login', 'UsuarioController::login');

$routes->post('login', 'UsuarioController::autenticar');

$routes->get('logout', 'UsuarioController::logout');

$routes->get('recuperar-senha', 'UsuarioController::recuperarSenha');

$routes->post('recuperar-senha', 'UsuarioController::processarRecuperacao');

$routes->get('redefinir-senha/(:any)', 'UsuarioController::redefinirSenha/$1');

$routes->post('redefinir-senha', 'UsuarioController::processarRedefinicao');

//$routes->group('', ['filter' => 'admin:admin'], function($routes){
   // $routes->get('produtos/editar/(:num)',  'ProdutoController::editar/$1');
    //$routes->get('produtos/excluir/(:num)', 'ProdutoController::excluir/$1');
    //$routes->post('produtos/atualizar/(:num)', 'ProdutoController::atualizar/$1');
    //$routes->get('produtos/novo', 'ProdutoController::novo');
    //$routes->post('produtos/salvar', 'ProdutoController::salvar');
    // Outras rotas protegidas para administradores
//});

//localhost/produtos/excluir/1

$routes->get('email/teste', 'EmailController::enviar');


//estoques
//retorna a quantidade de um produto em estoque.
$routes->get('estoque', 'EstoqueController::index');
//retornar o formulario para adicionar estoque para o produto x.
//o :num é o id do produto.
$routes->get('estoque/adicionar/(:num)', 'EstoqueController::adicionar/$1');

//retorna o formulario para remover estoque para o produto x.
$routes->get('estoque/remover/(:num)', 'EstoqueController::remover/$1');

//retorna o formulario para editar a quantidade de estoque do produto x.
$routes->get('estoque/editar/(:num)', 'EstoqueController::editar/$1', ['filter' => 'admin:admin']);

//salva a quantidade de estoque para o produto x.
$routes->post('estoque/salvar', 'EstoqueController::salvar');

//atualiza a quantidade de estoque do produto x (edição direta).
$routes->post('estoque/atualizar-estoque', 'EstoqueController::atualizarEstoque'); 

//retornar o historico de movimentações de estoque para o produto x.
$routes->get('estoque/historico/(:num)', 'EstoqueController::historico/$1');    

//Rotas Api

$routes->get('api/status', 'Api\ApiController::api_status');
$routes->get('api/produtos', 'Api\ApiController::get_produtos');
$routes->post('api/checkout', 'Api\ApiController::checkout');
