<?php

Route::get('/frenteCaixa/fechar', 'FechamentoConferenciaController@form');
Route::post('/frenteCaixa/fecharPost', 'FechamentoConferenciaController@salvar');
Route::get('/frenteCaixa/fechamentoConferencia/{id}', 'FechamentoConferenciaController@relatorio')->where('id', '[0-9]+');
Route::get('/frenteCaixa/fechamentoConferenciaPrint/{id}', 'FechamentoConferenciaController@printRaw')->where('id', '[0-9]+');
