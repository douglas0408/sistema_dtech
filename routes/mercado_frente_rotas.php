<?php
/**
 * Inclua estas rotas no routes/mercado_modulo.php (ou web.php).
 * Prefixo alinhado ao delivery: /mercadoPedido/frente
 */
Route::group(['prefix' => 'mercadoPedido'], function () {
	Route::get('/frente', 'MercadoFrenteController@frente');
	Route::post('/frente/abrir', 'MercadoFrenteController@abrirPedido');
	Route::post('/frente/novoCliente', 'MercadoFrenteController@novoCliente');
	Route::get('/frente/{id}', 'MercadoFrenteController@frenteComPedido');
	Route::post('/frente/{id}/item', 'MercadoFrenteController@addItem');
	Route::get('/frente/{id}/item/{itemId}/remover', 'MercadoFrenteController@removeItem');
	Route::post('/frente/{id}/finalizar', 'MercadoFrenteController@finalizar');
	Route::get('/emAberto', 'MercadoFrenteController@emAberto');
});
