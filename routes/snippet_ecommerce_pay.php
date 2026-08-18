<?php
// Substitua o grupo ecommercePay em routes/web.php por:

Route::group(['prefix' => 'ecommercePay'], function(){
	Route::post('/boleto', 'EcommercePayController@paymentBoleto');
	Route::post('/pix', 'EcommercePayController@paymentPix');
	Route::post('/cartao', 'EcommercePayController@paymentCartao');
	Route::post('/paymentCard', 'EcommercePayController@paymentCard'); // alias legado
	Route::get('/consulta/{transacao_id}', 'EcommercePayController@consultaPagamento');
	Route::get('/finalizado/{hash}', 'EcommercePayController@finalizado');
});
