<?php

// Espelho do controle de comandas (mesma tabela pedidos).
// Caminhos curtos + aliases antigos para não dar 404.

$ctrl = 'PedidoControleModulosController';

Route::get('/qrcode/controle', $ctrl.'@controleQr');
Route::get('/qrcode/relatorio', $ctrl.'@relatorioQr');

Route::get('/autoatendimento/controle', $ctrl.'@controleAuto');
Route::get('/autoatendimento/relatorio', $ctrl.'@relatorioAuto');

Route::get('/pedidos/controleQrCode', $ctrl.'@controleQr');
Route::get('/pedidos/relatorioQrCode', $ctrl.'@relatorioQr');
Route::get('/pedidos/controleAutoatendimento', $ctrl.'@controleAuto');
Route::get('/pedidos/relatorioAutoatendimento', $ctrl.'@relatorioAuto');

$crud = 'PedidoModuloCrudController';
Route::get('/qrcode/pedidos', $crud.'@listaQr');
Route::get('/qrcode/ver/{id}', $crud.'@verQr')->where('id', '[0-9]+');
Route::get('/qrcode/desativar/{id}', $crud.'@desativarQr')->where('id', '[0-9]+');
Route::get('/qrcode/deleteItem/{id}', $crud.'@deleteItemQr')->where('id', '[0-9]+');

Route::get('/autoatendimento/pedidos', $crud.'@listaAuto');
Route::get('/autoatendimento/ver/{id}', $crud.'@verAuto')->where('id', '[0-9]+');
Route::get('/autoatendimento/desativar/{id}', $crud.'@desativarAuto')->where('id', '[0-9]+');
Route::get('/autoatendimento/deleteItem/{id}', $crud.'@deleteItemAuto')->where('id', '[0-9]+');

