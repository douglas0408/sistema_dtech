<?php
/**
 * Em routes/web.php, DENTRO de:
 * Route::group(['prefix' => 'loja'], function(){ ... });
 *
 * Garanta estas linhas (pode haver duplicata da primeira — ok):
 */
Route::post('/addProduto', 'EcommerceController@addProduto');
Route::post('/{id}/addProduto', 'EcommerceController@addProduto'); // compatível com form antigo
