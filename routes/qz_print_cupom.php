<?php
use Illuminate\Support\Facades\Route;
Route::get('/qz/print/cupom/{id}', 'QzPrintCupomController@cupom')->where('id', '[0-9]+');
