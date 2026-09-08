<?php
use Illuminate\Support\Facades\Route;
Route::get('/pedidos/emAbertoQrCode', 'PdvModulosLocalController@qrcode');
Route::get('/pedidos/emAbertoAutoSenha', 'PdvModulosLocalController@autoatendimento');
Route::get('/pedidos/pdvDetalheAuto/{id}', 'PdvModulosLocalController@detalhe')->where('id', '[0-9]+');
Route::get('/pedidos/pdvApontarAuto/{id}', 'PdvModulosLocalController@apontar')->where('id', '[0-9]+');
Route::get('/pedidos/pdvContagensLocal', 'PdvModulosLocalController@contagens');
Route::get('/pedidos/pdvFinalizarAuto/{id}', 'PdvModulosLocalController@finalizarAuto')->where('id', '[0-9]+');
Route::post('/pedidos/pdvFinalizarAuto/{id}', 'PdvModulosLocalController@finalizarAuto')->where('id', '[0-9]+');
Route::get('/pedidos/emAbertoComandas', 'PedidoSepararQrController@emAbertoComandas');
Route::post('/pedidos/abrir', 'PedidoSepararQrController@abrir');
Route::get('/pedidos/pdvMarcarImpresso/{id}', 'PdvModulosLocalController@marcarImpresso')->where('id', '[0-9]+');
Route::post('/pedidos/pdvMarcarImpresso/{id}', 'PdvModulosLocalController@marcarImpresso')->where('id', '[0-9]+');
Route::get('/pedidos/imprimirEscPosPdv/{id}', 'PedidoEscPosPdvController@raw')->where('id', '[0-9]+');
Route::get('/qz/print/comanda/{id}', 'PedidoEscPosPdvController@raw')->where('id', '[0-9]+');
Route::get('/qz/print/pedido/{id}', 'PedidoEscPosPdvController@raw')->where('id', '[0-9]+');
Route::get('/pedidos/pdvFinalizarQr/{id}', 'PdvModulosLocalController@finalizarQr')->where('id', '[0-9]+');
Route::post('/pedidos/pdvFinalizarQr/{id}', 'PdvModulosLocalController@finalizarQr')->where('id', '[0-9]+');
