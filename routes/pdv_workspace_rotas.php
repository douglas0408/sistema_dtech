<?php
/**
 * Workspace PDV — comandas + autoatendimento + delivery.
 * No final de routes/web.php (apenas uma vez):
 *   require __DIR__.'/pdv_workspace_rotas.php';
 *
 * NÃO precisa de require pdv_delivery_api.php
 */

// Comandas
Route::get('/pedidos/emAbertoComandas', 'PdvWorkspaceController@comandas');
Route::get('/pedidos/pdvDetalheComanda/{id}', 'PdvWorkspaceController@detalhe')->where('id', '[0-9]+');

// Autoatendimento / QRCode
Route::get('/pedidos/emAbertoAutoatendimento', 'PdvWorkspaceController@autoatendimento');
Route::get('/pedidos/pdvDetalheAuto/{id}', 'PdvWorkspaceController@detalhe')->where('id', '[0-9]+');

// Delivery no PDV (lista + detalhe)
Route::get('/pedidosDelivery/pdvLista', 'PedidoDeliveryController@pdvLista');
Route::get('/pedidosDelivery/pdvDetalhe/{id}', 'PedidoDeliveryController@pdvDetalhe')->where('id', '[0-9]+');
Route::get('/pedidosDelivery/listaParaPdv', 'PedidoDeliveryController@listaParaPdv');
