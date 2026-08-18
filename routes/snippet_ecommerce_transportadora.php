<?php
/**
 * Cole em routes/web.php (área autenticada do backend):
 */

Route::group(['prefix' => 'ecommerceTransportadora'], function () {
	Route::get('/', 'EcommerceTransportadoraController@index');
	Route::post('/save', 'EcommerceTransportadoraController@save');
	Route::get('/delete/{id}', 'EcommerceTransportadoraController@delete');
});
