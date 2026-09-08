<?php
use Illuminate\Support\Facades\Route;
Route::get('/pedidos/emAbertoQrCode', 'PdvModulosLocalController@qrcode');
Route::get('/pedidos/emAbertoAutoSenha', 'PdvModulosLocalController@autoatendimento');
