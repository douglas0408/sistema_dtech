<?php
use Illuminate\Support\Facades\Route;
Route::get('/atendimento/removerItem/{id}', 'AutoatendimentoItemController@remover')->where('id', '[0-9]+');
