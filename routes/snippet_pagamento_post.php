<?php
// Dentro do grupo Route::group(['prefix' => 'loja'], ...):
Route::get('/pagamento', 'EcommerceController@pagamento');
Route::post('/pagamento', 'EcommerceController@pagamento'); // necessário para o formulário de endereço/frete
