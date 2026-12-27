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
    Route::get('/usuarios', 'Api\GarcomApiController@usuarios');
    Route::get('/me', 'Api\GarcomApiController@me');
    Route::get('/mesas', 'Api\GarcomApiController@mesas');
    Route::get('/categorias', 'Api\GarcomApiController@categorias');
    Route::get('/produtos', 'Api\GarcomApiController@produtos');
    Route::get('/produtos/{id}/complementos', 'Api\GarcomApiController@complementosProduto');
    Route::get('/comandas', 'Api\GarcomApiController@comandas');
    Route::post('/comandas/abrir', 'Api\GarcomApiController@abrir');
    Route::get('/comandas/{id}', 'Api\GarcomApiController@detalhe');
    Route::post('/itens/lote', 'Api\GarcomApiController@lancarItens');
    Route::delete('/itens/{id}', 'Api\GarcomApiController@removerItem');
    Route::post('/itens/{id}/cancelar', 'Api\GarcomApiController@removerItem');
    Route::post('/enviar-producao', 'Api\GarcomApiController@enviarProducao');
    Route::get('/telas', 'Api\GarcomApiController@telas');
    Route::get('/producao', 'Api\GarcomApiController@producao');
    Route::post('/producao/pronto', 'Api\GarcomApiController@producaoPronto');
    Route::post('/producao/iniciar', 'Api\GarcomApiController@producaoIniciar');
    Route::post('/producao/pausar', 'Api\GarcomApiController@producaoPausar');
    Route::post('/producao/finalizar', 'Api\GarcomApiController@producaoFinalizar');
    Route::post('/producao/reiniciar', 'Api\GarcomApiController@producaoReiniciar');
    Route::post('/producao/entregue', 'Api\GarcomApiController@producaoEntregue');
    Route::post('/producao/desfazer-ultimos', 'Api\GarcomApiController@producaoDesfazerUltimos');
    Route::post('/producao/desfazer', 'Api\GarcomApiController@producaoDesfazer');
    Route::post('/producao/ciente-cancelamento', 'Api\GarcomApiController@producaoCienteCancelamento');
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

Route::group(['prefix' => 'controleCozinha'], function () {
    Route::match(['get', 'post'], '/producaoEstado', 'CozinhaController@producaoEstado');
});
