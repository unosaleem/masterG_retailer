<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RetailerController;
use App\Http\Controllers\Api\UserController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| SUPER ADMIN ONLY (USER MANAGEMENT)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'role:super_admin'])->group(function () {

    // ✅ Only Super Admin can create users
    Route::post('/users', [UserController::class, 'store']);

    // ✅ Only Super Admin can delete users
    Route::post('/users/{id}/delete', [UserController::class, 'destroy']);
});

/*
|--------------------------------------------------------------------------
| ADMIN + SUPER ADMIN (RETAILER MANAGEMENT)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum'])->group(function () {

    // 🔹 GET APIs
    Route::get('/retailers', [RetailerController::class, 'index']);
    Route::get('/retailers/{id}', [RetailerController::class, 'show']);

    // 🔹 POST APIs
    Route::post('/retailers', [RetailerController::class, 'store']);
    Route::post('/retailers/{id}', [RetailerController::class, 'update']);

    // 🔹 Soft delete & restore
    Route::post('/retailers/{id}/delete', [RetailerController::class, 'destroy']);
    Route::post('/retailers/{id}/restore', [RetailerController::class, 'restore']);

    // 🔹 Images
    Route::post('/retailers/{id}/images', [RetailerController::class, 'uploadImage']);
    Route::post('/retailers/{id}/images/{image_id}/delete', [RetailerController::class, 'deleteImage']);
});
