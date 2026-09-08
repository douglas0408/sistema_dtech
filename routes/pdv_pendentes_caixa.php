<?php
use Illuminate\Support\Facades\Route;
Route::get('/pedidos/pdvContagensLocal', 'PdvModulosLocalController@contagens');
Route::get('/frenteCaixa/pedidosPendentes', 'FechamentoConferenciaController@pedidosPendentes');
