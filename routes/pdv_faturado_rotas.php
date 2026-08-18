<?php
// Se a rota já existir no group pedidosDelivery, ignore esta.
// Alternativa segura com nome único:
Route::get('/pedidosDelivery/marcarFaturado/{id}', 'PedidoDeliveryController@marcarFaturado');
