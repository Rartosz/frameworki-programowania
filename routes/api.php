<?php

use App\Http\Controllers\Api\OfferController;
use Illuminate\Support\Facades\Route;

/*
| Wszystkie trasy z tego pliku mają prefiks /api.
| apiResource tworzy 5 tras: index, store, show, update, destroy.
*/
Route::apiResource('offers', OfferController::class);
