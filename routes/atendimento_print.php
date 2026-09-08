<?php
use Illuminate\Support\Facades\Route;
Route::get('/atendimento/print/{id}', 'AutoatendimentoPrintController@raw')->where('id', '[0-9]+');
