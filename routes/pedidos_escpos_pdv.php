<?php
use Illuminate\Support\Facades\Route;
Route::get('/pedidos/imprimirEscPosPdv/{id}', 'PedidoEscPosPdvController@raw')->where('id', '[0-9]+');
Route::get('/qz/print/comanda/{id}', 'PedidoEscPosPdvController@raw')->where('id', '[0-9]+');
Route::get('/pedidosDelivery/imprimirEscPos/{id}', 'QzPrintController@pedido')->where('id', '[0-9]+');
Route::get('/qz/print/delivery/{id}', 'QzPrintController@pedido')->where('id', '[0-9]+');
