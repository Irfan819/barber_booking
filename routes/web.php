<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminServiceController;
use App\Http\Controllers\AdminStaffController;


/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('welcome');


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Auth::routes();


/*
|--------------------------------------------------------------------------
| USER AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/home', [HomeController::class, 'index'])
        ->name('home');


    /*
    | PROFILE
    */

    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile');

    Route::post('/profile/update', [ProfileController::class, 'update'])
        ->name('profile.update');


    /*
    | BOOKING FLOW
    */

    Route::get('/booking/services', [BookingController::class, 'services'])
        ->name('booking.services');

    Route::get('/booking/staff/{service}', [BookingController::class, 'staff'])
        ->name('booking.staff');

    Route::get('/booking/time/{service}/{staff}', [BookingController::class, 'time'])
        ->name('booking.time');

    Route::get('/booking/payment/{service}/{staff}', [BookingController::class, 'payment'])
        ->name('booking.payment');

    Route::post('/booking/store', [BookingController::class, 'store'])
        ->name('booking.store');

    Route::get('/booking/success', [BookingController::class, 'success'])
        ->name('booking.success');

});


/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('admin')->group(function () {

    Route::get('/', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    Route::get('/bookings', [AdminController::class, 'bookings'])
        ->name('admin.bookings');

    Route::post('/bookings/{booking}/update-status',
        [AdminController::class, 'updateBookingStatus'])
        ->name('admin.bookings.updateStatus');

    // SERVICES CRUD
    Route::resource('/services', AdminServiceController::class)
        ->names('admin.services');

    // STAFF CRUD
    Route::resource('/staff', AdminStaffController::class)
        ->names('admin.staff');

});
