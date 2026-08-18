<?php
Route::get('/loja/cadastro', 'EcommerceController@cadastro');
Route::post('/loja/cadastro', 'EcommerceController@cadastroPost');
Route::get('/loja/ativar/{id}/{token}', 'EcommerceController@ativarConta');
