<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Backends\DashboardController;
use App\Http\Controllers\Backends\DoctorController;
use App\Http\Controllers\Backends\UserController;
use App\Http\Middleware\RoleMiddleware;

Route::controller(PageController::class)
    ->name('pages.')
    ->group(function () {

        Route::get('/', 'home')->name('home');
        Route::get('/about', 'about')->name('about');
        Route::get('/departments', 'departments')->name('departments');
        Route::get('/services', 'services')->name('services');
        Route::get('/doctors', 'doctors')->name('doctors');

        Route::get('/department-details', 'departmentDetails')->name('department-details');
        Route::get('/service-details', 'serviceDetails')->name('service-details');

        Route::get('/appointment', 'appointment')->name('appointment');
        Route::get('/testimonials', 'testimonials')->name('testimonials');
        Route::get('/faq', 'faq')->name('faq');
        Route::get('/gallery', 'gallery')->name('gallery');

        Route::get('/terms', 'terms')->name('terms');
        Route::get('/privacy', 'privacy')->name('privacy');
        Route::get('/contact', 'contact')->name('contact');
    });


Route::middleware(['auth', RoleMiddleware::class])
    ->prefix('backends')
    ->name('backends.')
    ->group(function () {

        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Doctors (CRUD)
        Route::prefix('doctors')->name('doctors.')->group(function () {

            Route::get('/', [DoctorController::class, 'index'])->name('index');
            Route::get('/create', [DoctorController::class, 'create'])->name('create');
            Route::post('/', [DoctorController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [DoctorController::class, 'edit'])->name('edit');
            Route::put('/{id}', [DoctorController::class, 'update'])->name('update');
            Route::delete('/{id}', [DoctorController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('users')->name('users.')->group(function () {

            Route:: get('/', [UserController::class, 'index'])->name('index');
            Route::get('/create', [UserController::class, 'create'])->name('create');
            Route::post('/', [UserController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');
            Route::put('/{id}', [UserController::class, 'update'])->name('update');
            Route::delete('/{id}', [UserController::class, 'destroy'])->name('destroy');
        });

    });

    Auth::routes();

    Route::get('/home', [HomeController::class, 'index'])->name('home');
