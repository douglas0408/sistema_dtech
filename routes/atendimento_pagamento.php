<?php
use Illuminate\Support\Facades\Route;

Route::get('/atendimento/pagamento', 'AutoatendimentoPagamentoController@tela');
Route::post('/atendimento/pagamento/confirmar', 'AutoatendimentoPagamentoController@confirmar');
Route::post('/atendimento/pix/criar', 'AutoatendimentoPagamentoController@pixCriar');
Route::get('/atendimento/pix/status/{id}', 'AutoatendimentoPagamentoController@pixStatus')->where('id', '[0-9]+');
Route::get('/atendimento/retirar/{id}', 'AutoatendimentoController@retirar')->where('id', '[0-9]+');
