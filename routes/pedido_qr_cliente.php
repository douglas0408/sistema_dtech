<?php
use Illuminate\Support\Facades\Route;
Route::get('/pedido/open/{id}', 'PedidoQrClienteController@open')->where('id', '[0-9]+');
Route::get('/pedido', 'PedidoQrClienteController@index');
Route::get('/pedido/produtos/{categoriaId?}', 'PedidoQrClienteController@produtos')->where('categoriaId', '[0-9]+');
Route::post('/pedido/add', 'PedidoQrClienteController@add');
Route::get('/pedido/meu', 'PedidoQrClienteController@meuPedido');
Route::get('/pedido/resumo', 'PedidoQrClienteController@resumo');
Route::post('/pedido/remover/{id}', 'PedidoQrClienteController@remover')->where('id', '[0-9]+');
Route::post('/pedido/enviar', 'PedidoQrClienteController@enviar');
