<?php
// Webapp
Route::get('/mercado', 'MercadoWebController@index');
Route::get('/mercado/produto/{id}', 'MercadoWebController@produto');
Route::get('/mercado/carrinho', 'MercadoWebController@carrinho');
Route::post('/mercado/carrinho/add', 'MercadoWebController@addCarrinho');
Route::post('/mercado/carrinho/update', 'MercadoWebController@updateCarrinho');
Route::get('/mercado/carrinho/remover/{id}', 'MercadoWebController@removeCarrinho');
Route::get('/mercado/login', 'MercadoWebController@loginForm');
Route::post('/mercado/login', 'MercadoWebController@login');
Route::get('/mercado/registro', 'MercadoWebController@registroForm');
Route::post('/mercado/registro', 'MercadoWebController@registro');
Route::get('/mercado/ativar/{token}', 'MercadoWebController@ativar');
Route::get('/mercado/logout', 'MercadoWebController@logout');
Route::get('/mercado/checkout', 'MercadoWebController@checkout');
Route::post('/mercado/finalizar', 'MercadoWebController@finalizar');
Route::get('/mercado/pedido/{hash}', 'MercadoWebController@pedidoHash');
Route::get('/mercado/meus-pedidos', 'MercadoWebController@meusPedidos');
Route::post('/mercado/push-token', 'MercadoWebController@savePushToken');

Route::group(['prefix' => 'configMercado'], function () {
	Route::get('/', 'MercadoConfigController@index');
	Route::post('/save', 'MercadoConfigController@save');
});

Route::group(['prefix' => 'mercadoPedido'], function () {
	Route::get('/', 'MercadoPedidoController@index');
	Route::get('/ver/{id}', 'MercadoPedidoController@ver');
	Route::get('/status/{id}', 'MercadoPedidoController@alterarStatus');
	Route::get('/frente', 'MercadoFrenteController@frente');
	Route::post('/frente/abrir', 'MercadoFrenteController@abrirPedido');
	Route::post('/frente/novoCliente', 'MercadoFrenteController@novoCliente');
	Route::get('/frente/{id}', 'MercadoFrenteController@frenteComPedido');
	Route::post('/frente/{id}/item', 'MercadoFrenteController@addItem');
	Route::get('/frente/{id}/item/{itemId}/remover', 'MercadoFrenteController@removeItem');
	Route::post('/frente/{id}/finalizar', 'MercadoFrenteController@finalizar');
	Route::get('/emAberto', 'MercadoFrenteController@emAberto');
});

Route::group(['prefix' => 'mercadoCategoria'], function () {
	Route::get('/', 'MercadoCategoriaController@index');
	Route::get('/new', 'MercadoCategoriaController@new');
	Route::get('/edit/{id}', 'MercadoCategoriaController@edit');
	Route::get('/delete/{id}', 'MercadoCategoriaController@delete');
	Route::post('/save', 'MercadoCategoriaController@save');
	Route::post('/update', 'MercadoCategoriaController@update');
});

Route::group(['prefix' => 'mercadoProduto'], function () {
	Route::get('/', 'MercadoProdutoController@index');
	Route::get('/new', 'MercadoProdutoController@new');
	Route::get('/edit/{id}', 'MercadoProdutoController@edit');
	Route::get('/delete/{id}', 'MercadoProdutoController@delete');
	Route::get('/status/{id}', 'MercadoProdutoController@alterarStatus');
	Route::get('/destaque/{id}', 'MercadoProdutoController@alterarDestaque');
	Route::post('/save', 'MercadoProdutoController@save');
	Route::post('/update', 'MercadoProdutoController@update');
});

Route::group(['prefix' => 'mercadoBairro'], function () {
	Route::get('/', 'MercadoBairroController@index');
	Route::get('/new', 'MercadoBairroController@new');
	Route::get('/edit/{id}', 'MercadoBairroController@edit');
	Route::get('/delete/{id}', 'MercadoBairroController@delete');
	Route::post('/save', 'MercadoBairroController@save');
	Route::post('/update', 'MercadoBairroController@update');
});

Route::group(['prefix' => 'mercadoMotoboy'], function () {
	Route::get('/', 'MercadoMotoboyController@index');
	Route::get('/new', 'MercadoMotoboyController@new');
	Route::get('/edit/{id}', 'MercadoMotoboyController@edit');
	Route::get('/delete/{id}', 'MercadoMotoboyController@delete');
	Route::post('/save', 'MercadoMotoboyController@save');
	Route::post('/update', 'MercadoMotoboyController@update');
});

require __DIR__.'/clientes_mercado_rotas.php';
