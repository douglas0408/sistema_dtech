<?php
// Rotas QZ Tray - nao redeclarar rotas que ja existem em web.php
use Illuminate\Support\Facades\Route;

Route::get('/qz/print/pedido/{id}', 'QzPrintController@pedido');
Route::get('/qz/print/cupom/{id}', 'QzPrintController@cupom');
