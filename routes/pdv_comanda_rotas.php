<?php
Route::group(['prefix' => 'pdvComanda'], function () {
    Route::get('/mesas', 'PdvComandaController@listaMesas');
    Route::post('/indicarMesa', 'PdvComandaController@indicarMesa');
});
