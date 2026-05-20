<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('login', function () {
    return view('login');
});

Route::get('register', function () {
    return view('register');
});

Route::get('home', [HomeController::class, 'display'])->name('home');


Route::post('regSub', [RegisterController::class, 'register'])->name('regSub');
Route::post('login', [LoginController::class, 'login'])->name('loginSub');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('person/{person}/edit', [PersonController::class, 'edit'])->name('person.edit');
Route::put('person/{person}', [PersonController::class, 'update'])->name('person.update');
Route::delete('person/{person}', [PersonController::class, 'destroy'])->name('person.destroy');
