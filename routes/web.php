<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;

//Route::get('/', function () {
 //   return view('welcome');
//});

Route::get('/', function () {
        return view('register-page');
})->name('register.page');

Route::post('/register', [RegisterController::class, 'register'])
        ->name('register.submit');

Route::get('/login', function () {
        return view('login-page');
})->name('login');

Route::post('/login', [LoginController::class, 'login'])
        ->name('login.submit');

Route::get('/dashboard', function (){
        return view ('dashboard');
})->name('dashboarda');