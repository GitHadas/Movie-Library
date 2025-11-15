<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;

Route::controller(MovieController::class)
    ->prefix('movies')
    ->group(function () {
        Route::post('/import', 'import');
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::get('/{uuid}', 'show');
        Route::put('/{uuid}', 'update');
        Route::delete('/{uuid}', 'destroy');
    });
