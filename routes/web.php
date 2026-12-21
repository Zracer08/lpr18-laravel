<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => to_route('catalog.index'));
Route::get('/hello/{name?}', fn (string $name = 'гость') => "Привет, {$name}!")
    ->where('name', '\p{L}+')->name('hello');

Route::prefix('catalog')->name('catalog.')->controller(CatalogController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/stats', 'stats')->name('stats');
    Route::get('/airport/{airport?}', 'byAirport')->name('airport');
    Route::get('/code/{code}', 'byCode')->where('code', '[A-Z]{2}-[0-9]{4}')->name('code');
    Route::get('/{id}', 'show')->whereNumber('id')->name('show');
});

Route::get('/feedback', [PageController::class, 'feedbackForm'])->name('feedback.form');
Route::post('/feedback', [PageController::class, 'feedbackSend'])->name('feedback.send');
