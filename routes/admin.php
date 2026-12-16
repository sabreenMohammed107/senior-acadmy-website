<?php

use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InboxController;
use App\Http\Controllers\Admin\IntroVideoController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SubscriberController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'create'])->name('login');
        Route::post('login', [AuthController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('logout', [AuthController::class, 'destroy'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
        Route::post('analytics/refresh', [AnalyticsController::class, 'refresh'])->middleware('throttle:6,1')->name('analytics.refresh');

        // How long visitors watched each course's intro video (before the {resource} routes).
        Route::get('intro-videos/{course?}', IntroVideoController::class)->where('course', implode('|', array_keys(\App\Models\VideoWatch::COURSES)))->name('intro-videos');

        Route::get('settings/{group?}', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('settings/{group}', [SettingsController::class, 'update'])->name('settings.update');

        // What visitors send from the site's forms (before the {resource} routes, which would catch these paths).
        Route::controller(InboxController::class)->prefix('inbox')->name('inbox.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('export', 'export')->name('export');
            Route::get('{submission}', 'show')->name('show');
            Route::put('{submission}', 'update')->name('update');
            Route::patch('{submission}/read', 'read')->name('read');
            Route::delete('{submission}', 'destroy')->name('destroy');
            Route::get('{submission}/attachment/{file?}', 'attachment')->where('file', 'id-card')->name('attachment');
        });
        Route::controller(SubscriberController::class)->prefix('subscribers')->name('subscribers.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('export', 'export')->name('export');
            Route::patch('{subscriber}', 'toggle')->name('toggle');
            Route::delete('{subscriber}', 'destroy')->name('destroy');
        });

        Route::controller(ResourceController::class)->where(['resource' => '[a-z0-9-]+', 'id' => '[0-9]+'])->group(function () {
            Route::get('{resource}', 'index')->name('resources.index');
            Route::get('{resource}/create', 'create')->name('resources.create');
            Route::post('{resource}', 'store')->name('resources.store');
            Route::post('{resource}/copy', 'copy')->name('resources.copy');
            Route::get('{resource}/copy-fields', 'copyFields')->name('resources.copy-fields');
            Route::get('{resource}/{id}/edit', 'edit')->name('resources.edit');
            Route::put('{resource}/{id}', 'update')->name('resources.update');
            Route::delete('{resource}/{id}', 'destroy')->name('resources.destroy');
        });
    });
});
