<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Import Controllers
|--------------------------------------------------------------------------
*/

// Auth Controllers
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// User Controllers
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\ReserveController;
use App\Http\Controllers\User\HistoryController;
use App\Http\Controllers\User\ContactController;
use App\Http\Controllers\User\PaymentController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\LandingPageController;
use App\Http\Controllers\Admin\PackageController;

/*
|--------------------------------------------------------------------------
| Import Models
|--------------------------------------------------------------------------
*/

use App\Models\LandingPage;
use App\Models\LandingFacility;
use App\Models\LandingGame;
use App\Models\LandingRoom;

/*
|--------------------------------------------------------------------------
| Public Routes - Landing Page
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $landing = LandingPage::first();

    $facilities = LandingFacility::take(3)->get();
    $games = LandingGame::take(6)->get();
    $rooms = LandingRoom::take(3)->get();

    return view('welcome', compact('landing', 'facilities', 'games', 'rooms'));
})->name('welcome');

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    // Register
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.store');

    // Login
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.store');
});

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    // Home Page - Dashboard User
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| User Routes - Role User
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:user'])->group(function () {
    /*
    |--------------------------------------------------------------------------
    | Reserve / Booking
    |--------------------------------------------------------------------------
    */

    Route::get('/reserve', [ReserveController::class, 'create'])->name('user.reserve');
    Route::post('/reserve', [ReserveController::class, 'store'])->name('user.reserve.store');

    Route::get('/reserve/rooms/{typeId}', [ReserveController::class, 'getRoomsByType'])
        ->name('user.reserve.rooms');

    Route::get('/reserve/packages/{typeId}', [ReserveController::class, 'getPackagesByType'])
        ->name('user.reserve.packages');

    Route::post('/reserve/check-availability', [ReserveController::class, 'checkAvailability'])
        ->name('user.reserve.check');

    Route::get('/reserve/payment/{id}', [ReserveController::class, 'showPayment'])
        ->name('user.reserve.qr');

    /*
    |--------------------------------------------------------------------------
    | Payment Upload
    |--------------------------------------------------------------------------
    */

    Route::post('/reserve/payment/{id}/upload', [PaymentController::class, 'uploadProof'])
        ->name('user.payment.upload');

    /*
    |--------------------------------------------------------------------------
    | Check Booking Status Realtime
    |--------------------------------------------------------------------------
    */

    Route::get('/check-booking-status/{id}', [ReserveController::class, 'checkStatus'])
        ->name('user.booking.status');

    /*
    |--------------------------------------------------------------------------
    | History / Riwayat Booking
    |--------------------------------------------------------------------------
    */

    Route::get('/history', [HistoryController::class, 'index'])->name('user.history');

    Route::post('/history/{id}/cancel', [HistoryController::class, 'cancel'])
        ->name('user.history.cancel');

    /*
    |--------------------------------------------------------------------------
    | Contact
    |--------------------------------------------------------------------------
    */

    Route::get('/contact', [ContactController::class, 'create'])->name('user.contact');

    Route::post('/contact', [ContactController::class, 'store'])
        ->name('user.contact.store');
});

/*
|--------------------------------------------------------------------------
| Admin Routes - Role Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | Landing Page Management
        |--------------------------------------------------------------------------
        */

        Route::get('/landing-page', [LandingPageController::class, 'edit'])
            ->name('landing.edit');

        Route::put('/landing-page', [LandingPageController::class, 'update'])
            ->name('landing.update');

        /*
        |--------------------------------------------------------------------------
        | Room Types Management
        |--------------------------------------------------------------------------
        */

        Route::resource('room-types', RoomTypeController::class);

        Route::patch('packages/{package}/toggle', [PackageController::class, 'toggle'])
            ->name('packages.toggle');

        Route::resource('packages', PackageController::class)->except(['show']);

        /*
        |--------------------------------------------------------------------------
        | Rooms Management
        |--------------------------------------------------------------------------
        */

        Route::resource('rooms', RoomController::class);

        /*
        |--------------------------------------------------------------------------
        | Bookings Management
        |--------------------------------------------------------------------------
        */

        Route::get('bookings', [BookingController::class, 'index'])
            ->name('bookings.index');

        Route::get('bookings/{id}', [BookingController::class, 'show'])
            ->name('bookings.show');

        Route::post('bookings/{id}/update-status', [BookingController::class, 'updateStatus'])
            ->name('bookings.update-status');

        Route::get('bookings/{id}/proof', [BookingController::class, 'showProof'])
            ->name('bookings.proof');

        Route::post('bookings/{id}/confirm', [BookingController::class, 'confirm'])
            ->name('bookings.confirm');

        Route::post('bookings/{id}/cancel', [BookingController::class, 'cancel'])
            ->name('bookings.cancel');

        Route::post('bookings/{id}/approve-payment', [BookingController::class, 'approvePayment'])
            ->name('bookings.approve-payment');

        Route::post('bookings/{id}/reject-payment', [BookingController::class, 'rejectPayment'])
            ->name('bookings.reject-payment');

        Route::delete('bookings/{id}', [BookingController::class, 'destroy'])
            ->name('bookings.destroy');

        /*
        |--------------------------------------------------------------------------
        | Users Management
        |--------------------------------------------------------------------------
        */

        Route::get('users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('users/{id}', [UserController::class, 'show'])
            ->name('users.show');

        Route::get('users/{id}/edit', [UserController::class, 'edit'])
            ->name('users.edit');

        Route::put('users/{id}', [UserController::class, 'update'])
            ->name('users.update');

        Route::delete('users/{id}', [UserController::class, 'destroy'])
            ->name('users.destroy');

        /*
        |--------------------------------------------------------------------------
        | Contacts Management
        |--------------------------------------------------------------------------
        */

        Route::get('contacts', [AdminContactController::class, 'index'])
            ->name('contacts.index');

        Route::get('contacts/{id}', [AdminContactController::class, 'show'])
            ->name('contacts.show');

        Route::delete('contacts/{id}', [AdminContactController::class, 'destroy'])
            ->name('contacts.destroy');
    });