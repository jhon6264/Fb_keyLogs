<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;

Route::get('/', function () {
    return view('index');  // Loads resources/views/index.blade.php
});

Route::get('/null', function () {
    return view('null');   // Loads resources/views/null.blade.php
});

Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);
Route::post('/register', [RegisterController::class, 'register']);