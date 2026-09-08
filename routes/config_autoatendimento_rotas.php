<?php
Route::group(['prefix' => 'configAutoatendimento'], function () {
    Route::get('/', 'ConfigAutoatendimentoController@index');
    Route::post('/save', 'ConfigAutoatendimentoController@save');
});

Route::group(['prefix' => 'atendimento', 'middleware' => ['autoAtendimentoAtivo']], function () {
    Route::get('/pingAtividade', 'AutoatendimentoController@pingAtividade');
    Route::get('/encerrarInatividade', 'AutoatendimentoController@encerrarInatividade');
});
