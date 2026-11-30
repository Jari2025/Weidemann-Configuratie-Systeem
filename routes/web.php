<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OfferteController;

Route::get('/', [OfferteController::class, 'create'])
    ->name('configuratie');