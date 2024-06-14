<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SecurityController;
use App\Http\Controllers\ReceptionistController;

Route::get('/', function () {
    return view('welcome');
});


Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/security/dashboard', [SecurityController::class, 'index'])->name('security.dashboard')->middleware('auth');
Route::get('/guest-book', [SecurityController::class, 'guestBook']);
Route::post('/guests', [SecurityController::class, 'store'])->name('guests.store');
Route::get('/guest-list', [SecurityController::class, 'guestData'])->name('guests.data');
Route::get('/guest-detail', [SecurityController::class, 'guestDetail'])->name('guests.detail');


Route::get('/receptionist/dashboard', [ReceptionistController::class, 'index'])->name('receptionist.dashboard')->middleware('auth');
Route::post('/validate', [ReceptionistController::class, 'validasi'])->name('validate');
Route::post('/checkout', [ReceptionistController::class, 'checkout'])->name('checkout');
Route::get('/register', [ReceptionistController::class, 'register']);
Route::post('/register', [ReceptionistController::class, 'registerStore'])->name('registerStore');
Route::get('/show-modal', [ReceptionistController::class, 'show'])->name('show.modal');
Route::post('/reset-password', [ReceptionistController::class, 'resetPassword'])->name('resetPassword');
Route::delete('/users/{id}', [ReceptionistController::class, 'destroy'])->name('users.destroy');

