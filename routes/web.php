<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SecurityController;
use App\Http\Controllers\ReceptionistController;

Route::get('/', function () {
    return view('welcome');
})->middleware('guest');

Route::get('/login', function () {
    return view('welcome');
})->name('login')->middleware('guest');

Route::post('/login-post', [AuthController::class, 'login'])->name('login.post')->middleware('guest');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth'])->group(function () {
    // Security Routes
    Route::get('/dashboard', [SecurityController::class, 'index'])->name('security.dashboard');
    Route::get('/guest-book', [SecurityController::class, 'guestBook']);
    Route::post('/guests', [SecurityController::class, 'store'])->name('guests.store');
    Route::get('/guest-list', [SecurityController::class, 'guestData'])->name('guests.data');
    Route::get('/guest-history', [SecurityController::class, 'historyGuest'])->name('guests.history');
    Route::get('/guest-detail', [SecurityController::class, 'guestDetail'])->name('guests.detail');
    Route::get('/guests-by-department/{departmentId}', [SecurityController::class, 'getGuestsByDepartment']);
Route::get('/guests-by-department-last-month/{departmentId}', [SecurityController::class, 'getGuestsByDepartmentLastMonth']);


    // Receptionist Routes
    Route::post('/validate', [ReceptionistController::class, 'validasi'])->name('validate');
    Route::post('/checkout', [ReceptionistController::class, 'checkout'])->name('checkout');
    Route::get('/register', [ReceptionistController::class, 'register']);
    Route::post('/register', [ReceptionistController::class, 'registerStore'])->name('registerStore');
    Route::get('/show-modal', [ReceptionistController::class, 'show'])->name('show.modal');
    Route::post('/reset-password', [ReceptionistController::class, 'resetPassword'])->name('resetPassword');
    Route::post('/users/{id}', [ReceptionistController::class, 'destroy'])->name('users.destroy');
    Route::post('/check-unique', [ReceptionistController::class,'checkUnique'])->name('check.unique');

});

