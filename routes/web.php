<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConfigPreviewController;

Route::get('/configure', [ConfigPreviewController::class, 'index'])->name('configure.index');
Route::post('/configure/import', [ConfigPreviewController::class, 'import'])->name('configure.import');

Route::get('/', function () {
    return view('welcome');
});
