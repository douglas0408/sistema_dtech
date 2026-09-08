<?php
/**
 * Incluir no FINAL de routes/web.php:
 *   require __DIR__.'/pedidos_enviar_producao.php';
 *
 * Botao em /pedidos/ver/{id} aponta para:
 *   GET /pedidos/enviarProducao?id={id}
 */
Route::get('/pedidos/enviarProducao', 'PedidoController@enviarProducao');
