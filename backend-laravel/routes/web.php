<?php

use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\MotorController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\SeoSettingController;

Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Booking
    Route::get('/bookings', [BookingController::class, 'index'])
        ->name('bookings.index');

    Route::get('/bookings/{booking}', [BookingController::class, 'show'])
        ->name('bookings.show');

    Route::get('/bookings/{booking}/edit', [BookingController::class, 'edit'])
        ->name('bookings.edit');

    Route::put('/bookings/{booking}', [BookingController::class, 'update'])
        ->name('bookings.update');

    Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])
        ->name('bookings.status');

    // Motor
    Route::resource('motors', MotorController::class)
        ->except(['show']);

    Route::patch('/motors/{motor}/toggle-status',
        [MotorController::class, 'toggleStatus']
    )->name('motors.toggle-status');

    // Review
    Route::resource('reviews', ReviewController::class)
        ->except(['show']);

    Route::patch(
        '/reviews/{review}/toggle-status',
        [ReviewController::class, 'toggleStatus']
    )->name('reviews.toggle-status');

    // FAQ
    Route::resource('faqs', FaqController::class)
        ->except(['show']);

    Route::patch(
        '/faqs/{faq}/toggle-status',
        [FaqController::class, 'toggleStatus']
        )->name('faqs.toggle-status');

    // SEO Settings
    Route::get('/seo/{page}/edit', [SeoSettingController::class, 'edit'])
        ->name('seo.edit');

    Route::put('/seo/{page}', [SeoSettingController::class, 'update'])
        ->name('seo.update');
});