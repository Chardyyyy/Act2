<?php

use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TestController::class, 'home'])
    ->name('home');

Route::get('/contact', [TestController::class, 'contact'])
    ->name('contact');

Route::get('/about', [TestController::class, 'about'])
    ->name('about');

Route::get('/login', [TestController::class, 'login'])
    ->name('login');