<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ForgotPasswordController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/produk', [ProductController::class, 'index'])
->name('produk');
Route::get('/produk/{product:slug}', [ProductController::class, 'show'])
->name('produk.show');

Route::get('/layanan', function () {
    return view('layanan');
})->name('layanan');

Route::get('/galeri', function () {
    return view('galeri');
})->name('galeri');

Route::get('/login', [LoginController::class, 'index'])
->name('login')->middleware('guest');

Route::get('/forgot-password', [ForgotPasswordController::class, 'showForm'])
->middleware('guest')->name('password.request');

Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])
->middleware('guest')->name('password.email');

Route::post('/register', [RegisterController::class, 'register'])
->name('register');

Route::post('/login', [LoginController::class, 'authenticate'])
->name('loginSubmit');

Route::post('/', [LoginController::class, 'logout'])
->name('logout');

Route::get('/profil', [UsersController::class, 'index'])
->name('Profil')->middleware('auth');

Route::get('/admin', [AdminController::class, 'index'])
->name('admin')->middleware('is_admin');