<?php
Route::group(['prefix' => 'clientesMercado'], function () {
    Route::get('/', 'ClienteMercadoController@index');
    Route::get('/new', 'ClienteMercadoController@new');
    Route::get('/edit/{id}', 'ClienteMercadoController@edit');
    Route::get('/delete/{id}', 'ClienteMercadoController@delete');
    Route::get('/pesquisa', 'ClienteMercadoController@pesquisa');
    Route::post('/save', 'ClienteMercadoController@save');
    Route::post('/update', 'ClienteMercadoController@update');
    Route::get('/pedidos/{id}', 'ClienteMercadoController@pedidos');
    Route::get('/enderecos/{id}', 'ClienteMercadoController@enderecos');
    Route::get('/enderecosCreate/{cliente_id}', 'ClienteMercadoController@enderecosCreate');
    Route::post('/enderecosStore', 'ClienteMercadoController@enderecosStore');
    Route::get('/enderecosEdit/{id}', 'ClienteMercadoController@enderecoEdit');
    Route::get('/enderecosDelete/{id}', 'ClienteMercadoController@deleteEndereco');
    Route::post('/updateEndereco', 'ClienteMercadoController@updateEndereco');
    Route::get('/alterarStatus/{id}', 'ClienteMercadoController@alterarStatus');
    Route::get('/alterarSenha/{id}', 'ClienteMercadoController@alterarSenha');
    Route::post('/alterarSenha', 'ClienteMercadoController@alterarSenhaStore');
});
