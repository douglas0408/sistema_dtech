<?php
/**
 * COLE estes trechos em routes/web.php
 * ---------------------------------------------------------
 * 1) Dentro do grupo Route::group(['prefix' => 'clienteEcommerce'], function(){ ... });
 *    SUBSTITUA o bloco inteiro por:
 */

Route::group(['prefix' => 'clienteEcommerce'], function () {
	Route::get('/', 'ClienteEcommerceController@index');
	Route::get('/delete/{id}', 'ClienteEcommerceController@delete');
	Route::get('/edit/{id}', 'ClienteEcommerceController@edit');
	Route::get('/new', 'ClienteEcommerceController@new');
	Route::post('/save', 'ClienteEcommerceController@save');
	Route::post('/update', 'ClienteEcommerceController@update');
	Route::get('/alterarStatus/{id}', 'ClienteEcommerceController@alterarStatus');
	Route::get('/alterarSenha/{id}', 'ClienteEcommerceController@alterarSenha');
	Route::post('/alterarSenha', 'ClienteEcommerceController@alterarSenhaStore');
	Route::get('/reenviarAtivacao/{id}', 'ClienteEcommerceController@reenviarAtivacao');
});

/**
 * 2) Dentro do grupo Route::group(['prefix' => 'loja'], function(){ ... });
 *    ADICIONE estas linhas perto de login (ANTES de rotas com {id}/...):
 */

Route::get('/cadastro', 'EcommerceController@cadastro');
Route::post('/cadastro', 'EcommerceController@cadastroPost');
Route::get('/ativar/{id}/{token}', 'EcommerceController@ativarConta');
