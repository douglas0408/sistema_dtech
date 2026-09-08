<?php
/**
 * Rotas API do controle de delivery no PDV.
 * Inclua no final de routes/web.php:
 *   require __DIR__.'/pdv_delivery_api.php';
 *
 * Ou copie as linhas Route::get para dentro de:
 *   Route::group(['prefix' => 'pedidosDelivery'], function(){ ... });
 * (neste caso remova o prefixo "pedidosDelivery/" de cada path)
 */

Route::get('/pedidosDelivery/pdvLista', 'PedidoDeliveryController@pdvLista');
Route::get('/pedidosDelivery/pdvDetalhe/{id}', 'PedidoDeliveryController@pdvDetalhe')->where('id', '[0-9]+');
Route::get('/pedidosDelivery/listaParaPdv', 'PedidoDeliveryController@listaParaPdv');
