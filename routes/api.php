<?php

use App\Http\Controllers\Api\OfferController;
use Illuminate\Support\Facades\Route;

/*
| Wszystkie trasy z tego pliku mają prefiks /api.
| apiResource tworzy 5 tras: index, store, show, update, destroy.
| throttle:60,1 – maks. 60 zapytań na minutę z jednego adresu IP (ochrona przed spamem).
*/
Route::apiResource('offers', OfferController::class)
    ->middleware('throttle:60,1');
