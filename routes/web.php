<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/hello/{name?}', fn (string $name = 'гость') => "Привет, {$name}!")
    ->where('name', '\p{L}+')->name('hello');
