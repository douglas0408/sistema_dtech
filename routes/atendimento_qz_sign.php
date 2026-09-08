<?php
use Illuminate\Support\Facades\Route;
Route::post('/qz/sign', 'QzSignPublicController@sign');
Route::get('/qz/certificate', 'QzSignPublicController@certificate');
Route::post('/atendimento/qz/sign', 'QzSignPublicController@sign');
