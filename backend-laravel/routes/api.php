<?php

use App\Http\Controllers\Api\MotorController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\AdminBookingController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\FaqController;
use App\Http\Controllers\Api\SeoSettingController;

Route::get('/motors', [MotorController::class, 'index']);
Route::get('/motors/{slug}', [MotorController::class, 'show']);
Route::get(
    '/motors/{motor}/availability',
    [BookingController::class, 'checkAvailability']
);

Route::post('/bookings', [BookingController::class, 'store']);

// Admin routes buat booking di dashboard
Route::get('/admin/bookings', [AdminBookingController::class, 'index']);
Route::get('/admin/bookings/{booking}', [AdminBookingController::class, 'show']);
Route::patch('/admin/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus']);


// Review routes
Route::get('/reviews', [ReviewController::class, 'index']);

// FAQ routes
Route::get('/faqs', [FaqController::class, 'index']);

// SEO routes
Route::get('/seo/{page}', [SeoSettingController::class, 'show']);