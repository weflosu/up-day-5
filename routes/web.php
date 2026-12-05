<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/auth', 'users.authorization')->name('auth');
Route::view('/reg', 'users.registration')->name('reg');

Route::post('/auth', [\App\Http\Controllers\UserController::class, 'authPost']);
Route::post('/reg', [\App\Http\Controllers\UserController::class, 'regPost']);

Route::middleware('auth')->group(function () {
    Route::get('/logout', [\App\Http\Controllers\UserController::class, 'logout'])->name('logout');

});

