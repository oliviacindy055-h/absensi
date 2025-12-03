<?php

use App\Http\Controllers\IotController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(['verify.api.key'])->prefix('iot')->group(function () {
    Route::post('scan', [IotController::class, 'scan']);
    Route::post('pair', [IotController::class, 'pair']);
    Route::post('/save-uid', [IotController::class, 'saveUid']);
});

