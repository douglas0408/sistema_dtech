<?php
/**
 * Incluir no final de routes/web.php:
 *   require __DIR__.'/delivery_itens_remover.php';
 *
 * Se ja existir alguma destas rotas, nao duplique.
 */
Route::get('/deliveryProduto/itensRemover/{id}', 'DeliveryProdutoRemoverController@index')->where('id', '[0-9]+');
Route::post('/deliveryProduto/itensRemover/save', 'DeliveryProdutoRemoverController@save');
Route::get('/deliveryProduto/itensRemover/delete/{id}', 'DeliveryProdutoRemoverController@delete')->where('id', '[0-9]+');
Route::get('/cardapio/retirar/{id}', 'DeliveryProdutoRemoverController@webapp')->where('id', '[0-9]+');
