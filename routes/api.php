<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CotizacionController;
use App\Http\Controllers\DolarBlueController;
use App\Http\Controllers\DolarOficialController;
use App\Http\Controllers\DolarCclController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::middleware('throttle:5,1')->group(function () {
    Route::get('/promedio-dolar-blue/{month}', [DolarBlueController::class, 'promedioMensual']);
    Route::get('/promedio-dolar-oficial/{month}', [DolarOficialController::class, 'promedioMensual']);
    Route::get('/promedio-dolar-ccl/{month}', [DolarCclController::class, 'promedioMensual']);
});

