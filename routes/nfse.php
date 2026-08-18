<?php
/**
 * NFS-e padrao nacional
 * No FINAL de routes/web.php adicione:
 *   require __DIR__.'/nfse.php';
 */
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'nfse'], function () {
    Route::get('/', 'NfseController@index');
    Route::get('/preview/{ordemId}', 'NfseController@preview');
    Route::post('/emitir/{ordemId}', 'NfseController@emitir');
    Route::get('/ver/{id}', 'NfseController@ver');
    Route::get('/xml/{id}', 'NfseController@xml');
});
