<?php
use Illuminate\Support\Facades\Route;
Route::get('/pedidos/imprimirEscPosPdv/{id}', 'PedidoEscPosPdvController@raw')->where('id', '[0-9]+');
Route::get('/qz/print/comanda/{id}', 'PedidoEscPosPdvController@raw')->where('id', '[0-9]+');
Route::get('/qz/print/pedido/{id}', 'PedidoEscPosPdvController@raw')->where('id', '[0-9]+');
