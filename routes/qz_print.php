<?php
// Rotas QZ Tray - carregado por routes/web.php
// URLs: /qz/print/pedido/{id}  e  /qz/print/cupom/{id}

use Illuminate\Support\Facades\Route;

Route::get('/qz/print/pedido/{id}', 'QzPrintController@pedido');
Route::get('/qz/print/cupom/{id}', 'QzPrintController@cupom');
