<?php

use Illuminate\Support\Facades\Route;

/*
| Strony aplikacji. Same widoki są "puste" – dane pobierają z /api/offers
| przez Alpine.js (pokazując komunikat ładowania i ewentualne błędy).
*/
Route::view('/', 'offers.index')->name('home');

Route::view('/oferty/nowa', 'offers.form')->name('offers.create');

Route::get('/oferty/{id}', fn (int $id) => view('offers.show', ['id' => $id]))
    ->whereNumber('id')
    ->name('offers.show');

Route::get('/oferty/{id}/edycja', fn (int $id) => view('offers.form', ['id' => $id]))
    ->whereNumber('id')
    ->name('offers.edit');
