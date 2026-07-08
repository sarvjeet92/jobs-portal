<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

//Route::get('/', function () {
 //   return view('welcome');
//});

Route::get('/register', function () {
        return view('login-page');
    
})->name('register.page');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.submit');