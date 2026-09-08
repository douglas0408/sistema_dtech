<?php
if (!defined('CLIENTES_CONSULTA_CNPJ_OK')) {
    define('CLIENTES_CONSULTA_CNPJ_OK', 1);
    Route::get('/clientes/consultaCnpj', 'ClienteController@consultaCnpj');
}
