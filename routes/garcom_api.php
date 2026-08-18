<?php
/**
 * API App Garcom
 * No FINAL de routes/web.php:
 *   require __DIR__.'/garcom_api.php';
 *
 * OBRIGATORIO: atualize VerifyCsrfToken.php (vem neste pacote)
 */
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'garcom/api'], function () {
    Route::get('/ping', function () {
        return response()->json([
            'ok' => true,
            'msg' => 'API Garcom ativa',
            'tabela' => 'usuario',
            'hora' => date('c'),
        ]);
    });

    Route::match(['post', 'options'], '/login', 'Api\GarcomApiController@login');
    Route::get('/me', 'Api\GarcomApiController@me');
    Route::get('/mesas', 'Api\GarcomApiController@mesas');
    Route::get('/categorias', 'Api\GarcomApiController@categorias');
    Route::get('/produtos', 'Api\GarcomApiController@produtos');
    Route::get('/comandas', 'Api\GarcomApiController@comandas');
    Route::post('/comandas/abrir', 'Api\GarcomApiController@abrir');
    Route::get('/comandas/{id}', 'Api\GarcomApiController@detalhe');
    Route::post('/itens/lote', 'Api\GarcomApiController@lancarItens');
    Route::delete('/itens/{id}', 'Api\GarcomApiController@removerItem');
    Route::post('/enviar-producao', 'Api\GarcomApiController@enviarProducao');
    Route::get('/telas', 'Api\GarcomApiController@telas');
    Route::get('/mesas-ocupadas', 'Api\GarcomApiController@mesasOcupadas');
    Route::get('/mesas/{id}/itens', 'Api\GarcomApiController@mesaItens');
    Route::post('/atualizar-mesa', 'Api\GarcomApiController@atualizarMesa');
    Route::post('/finalizar-venda', 'Api\GarcomApiController@finalizarVenda');
    Route::get('/config', 'Api\GarcomApiController@config');
    Route::get('/print-auto', 'Api\GarcomApiController@printAuto');
    Route::get('/agente-impressao', 'Api\GarcomApiController@agenteImpressao');
    Route::post('/print-queue-done', 'Api\GarcomApiController@printQueueDone');
    Route::get('/print-queue', 'Api\GarcomApiController@printQueue');
    Route::get('/print-comanda-data', 'Api\GarcomApiController@printComandaData');
});
