<?php
/**
 * Rotas IBPT completas.
 * No routes/web.php: REMOVA o Route::group prefix /ibpt antigo e coloque no final:
 *   require __DIR__.'/ibpt.php';
 *
 * Sem as rotas POST importar-auto e importar-todas o sistema retorna 404.
 */
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => '/ibpt'], function () {
    Route::get('/', 'IbptController@index');
    Route::get('/new', 'IbptController@new');
    Route::post('/new', 'IbptController@importar');
    Route::get('/refresh/{id}', 'IbptController@refresh');
    Route::get('/ver/{id}', 'IbptController@ver');
    Route::post('/importar-auto', 'IbptController@importarAuto');
    Route::post('/importar-todas', 'IbptController@importarTodas');
});
