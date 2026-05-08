<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\PageController::class, 'home'])->name('pages.home');

Route::get('/about', [App\Http\Controllers\PageController::class, 'about'])->name('pages.about');

Route::get('/departments', [App\Http\Controllers\PageController::class, 'departments'])->name('pages.departments');

Route::get('/services', [App\Http\Controllers\PageController::class, 'services'])->name('pages.services');

Route::get('/doctors', [App\Http\Controllers\PageController::class, 'doctors'])->name('pages.doctors');

Route::get('/department-details', [App\Http\Controllers\PageController::class, 'department-details'])->name('pages.department-details');

Route::get('/service-details', [App\Http\Controllers\PageController::class, 'service-details'])->name('pages.service-details');

Route::get('/appointment', [App\Http\Controllers\PageController::class, 'appointment'])->name('pages.appointment');

Route::get('/testimonials', [App\Http\Controllers\PageController::class, 'testimonials'])->name('pages.testimonials');

Route::get('/faq', [App\Http\Controllers\PageController::class, 'faq'])->name('pages.faq');

Route::get('/gallery', [App\Http\Controllers\PageController::class, 'gallery'])->name('pages.gallery');

Route::get('/terms', [App\Http\Controllers\PageController::class, 'terms'])->name('pages.terms');

Route::get('/privacy', [App\Http\Controllers\PageController::class, 'privacy'])->name('pages.privacy');

Route::get('/contact', [App\Http\Controllers\PageController::class, 'contact'])->name('pages.contact');


Route::get('/backends', [App\Http\Controllers\Backends\DashboardController::class, 'index'])->name('backends.dashboard')->middleware('auth');

Route::get('/backends/doctors', [App\Http\Controllers\Backends\DoctorController::class, 'index'])->name('backends.doctors.index')->middleware('auth');

Route::get('/backends/doctors/create', [App\Http\Controllers\Backends\DoctorController::class, 'create'])->name('backends.doctors.create')->middleware('auth');

Route::post('/backends/doctors', [App\Http\Controllers\Backends\DoctorController::class, 'store'])->name('backends.doctors.store')->middleware('auth');

Route::get('/backends/doctors/{id}/edit', [App\Http\Controllers\Backends\DoctorController::class, 'edit'])->name('backends.doctors.edit')->middleware('auth');

Route::put('/backends/doctors/{id}', [App\Http\Controllers\Backends\DoctorController::class, 'update'])->name('backends.doctors.update')->middleware('auth');

Route::delete('/backends/doctors/{id}', [App\Http\Controllers\Backends\DoctorController::class, 'destroy'])->name('backends.doctors.destroy')->middleware('auth');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
