<?php

Route::get('/frenteCaixa/pix/config', 'PdvPixController@config');
Route::post('/frenteCaixa/pix/config', 'PdvPixController@salvar');
Route::post('/frenteCaixa/pix/criar', 'PdvPixController@criar');
Route::get('/frenteCaixa/pix/status/{id}', 'PdvPixController@status');
Route::post('/frenteCaixa/pix/cancelar/{id}', 'PdvPixController@cancelar');

Route::post('/frenteCaixa/formaPagamento/save', 'FormaPagamentoCaixaController@save');
Route::post('/frenteCaixa/formaPagamento/delete/{id}', 'FormaPagamentoCaixaController@delete')->where('id', '[0-9]+');
