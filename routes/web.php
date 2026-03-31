<?php
 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\AdminController;
 
// ===== PUBLIC =====
Route::get('/',         [HomeController::class, 'index'])->name('home');
Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule');
 
// ===== AUTH — нэвтрээгүй хүн л харна =====
Route::middleware('guest')->group(function () {
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');  // ← нэр заавал хэрэгтэй
    Route::post('/login',    [AuthController::class, 'login']);
});
 
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
 
// ===== ЗАХИАЛГА — зөвхөн нэвтэрсэн хэрэглэгч =====
Route::middleware('auth')->group(function () {
    Route::get('/book',                      [BookingController::class, 'create'])->name('book');
    Route::post('/book',                     [BookingController::class, 'store']);
    Route::get('/my-bookings',               [BookingController::class, 'myBookings'])->name('my-bookings');
    Route::post('/bookings/{id}/cancel',     [BookingController::class, 'cancel'])->name('bookings.cancel');
});
 
// ===== ADMIN — зөвхөн admin =====
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/',                          [AdminController::class, 'index'])->name('admin');
    Route::get('/halls/create',              [AdminController::class, 'createHall'])->name('admin.halls.create');
    Route::post('/halls',                    [AdminController::class, 'storeHall'])->name('admin.halls.store');
    Route::post('/bookings/{id}/confirm',    [AdminController::class, 'confirmBooking'])->name('admin.bookings.confirm');
    Route::post('/bookings/{id}/cancel',     [AdminController::class, 'cancelBooking'])->name('admin.bookings.cancel');
});
 