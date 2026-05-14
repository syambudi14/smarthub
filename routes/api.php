<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EquipmentApiController;
use App\Http\Controllers\Api\CheckinApiController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/logout', [AuthController::class, 'logout']);
    
    // API untuk mengambil data inventaris
    Route::get('/equipments', [EquipmentApiController::class, 'index']);
    Route::get('/equipments/{id}', [EquipmentApiController::class, 'show']);
    
    // API untuk mengirimkan status check-in/checkout secara real-time
    Route::post('/checkin', [CheckinApiController::class, 'store']);
});
