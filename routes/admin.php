<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\SettingsController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'create'])->name('login');
        Route::post('login', [AuthController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('logout', [AuthController::class, 'destroy'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::get('settings/{group?}', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('settings/{group}', [SettingsController::class, 'update'])->name('settings.update');

        Route::controller(ResourceController::class)->where(['resource' => '[a-z0-9-]+', 'id' => '[0-9]+'])->group(function () {
            Route::get('{resource}', 'index')->name('resources.index');
            Route::get('{resource}/create', 'create')->name('resources.create');
            Route::post('{resource}', 'store')->name('resources.store');
            Route::get('{resource}/{id}/edit', 'edit')->name('resources.edit');
            Route::put('{resource}/{id}', 'update')->name('resources.update');
            Route::delete('{resource}/{id}', 'destroy')->name('resources.destroy');
        });
    });
});
