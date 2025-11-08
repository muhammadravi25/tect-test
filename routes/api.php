<?php

use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\TravelDocumentController;
use App\Http\Controllers\Admin\TravelRouteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\Customer\LoginController;
use App\Http\Controllers\Customer\BookingController as CustomerBooking;
use App\Http\Controllers\Customer\TravelRouteController as CustomerTravelRoute;

Route::post('/register', [LoginController::class, 'register']);
Route::post('/login', [LoginController::class, 'login'])->name('login')->middleware('guest');

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth:sanctum');


Route::middleware('auth:sanctum', AdminMiddleware::class)->group(function () {
    Route::get('/admin/travel-routes', [TravelRouteController::class, 'index']);
    Route::post('/admin/travel-routes', [BookingController::class, 'store']);
    Route::put('/admin/travel-routes/{travelRoute}', [BookingController::class, 'update']);
    Route::delete('/admin/travel-routes/{travelRoute}', [BookingController::class, 'destroy']);

    Route::get('/admin/bookings', [BookingController::class, 'index']);
    Route::get('/admin/bookings/{booking}', [BookingController::class, 'show']);
    Route::patch('/admin/bookings/{booking}', [BookingController::class, 'update']);
    Route::delete('/admin/bookings/{booking}', [BookingController::class, 'delete']);

    Route::get('/admin/travel-document', [TravelDocumentController::class, 'index']);
    Route::post('/admin/travel-document', [TravelDocumentController::class, 'store']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/travel-routes', [CustomerTravelRoute::class, 'index']);
    Route::get('/travel-routes/{travelRoute}', [CustomerTravelRoute::class, 'formApply']);
    Route::post('/booking', [CustomerBooking::class, 'apply']);
});
