<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminRetailerController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;

/* =======================
| Admin Auth
======================= */
Route::get('/', [AdminAuthController::class,'showLogin'])->name('admin.login');
Route::get('/admin/login', [AdminAuthController::class,'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class,'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class,'logout'])->name('admin.logout');

/* =======================
| Admin Panel (Protected)
======================= */
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {


        Route::get('/dashboard', [AdminDashboardController::class,'index'])->name('dashboard');

        // Roles (ONLY Super Admin Profile)
        Route::get('/profile', [AdminProfileController::class,'index'])->name('profile');

        // Roles (ONLY Super Admin)
        Route::resource('roles', RoleController::class);

        // Permissions (ONLY Super Admin)
        Route::resource('permissions', PermissionController::class);


        // Retailer CRUD (Admin + Super Admin)
        Route::resource('retailers', AdminRetailerController::class);

        // Users (Admin + Super Admin)
        Route::resource('users', AdminUserController::class);


        Route::post('retailers/{id}/images',
            [AdminRetailerController::class,'uploadImages'])
            ->name('retailers.images.upload');

        Route::delete('retailer-images/{id}',
            [AdminRetailerController::class,'deleteImage'])
            ->name('retailers.images.delete');


        Route::post('retailers/{id}/toggle', [AdminRetailerController::class, 'toggleStatus'])
            ->name('retailers.toggle');

        Route::post(
            '/retailers/bulk',
            [AdminRetailerController::class, 'bulk']
        )->name('retailers.bulk');



    });
