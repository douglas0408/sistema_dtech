<?php
use Illuminate\Support\Facades\Route;

Route::get('/relatorios/formasPagamento', 'RelatorioExtraController@formasPagamento');
Route::get('/relatorios/pedidosDeliveryResumo', 'RelatorioExtraController@pedidosDeliveryResumo');
