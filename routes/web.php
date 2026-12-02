<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index'])->name('index');
Route::get('home', [HomeController::class, 'home'])->name('home');
Route::get('home/edit', [HomeController::class, 'edit'])->name('home.edit');
Route::put('home', [HomeController::class, 'update'])->name('home.update');
Route::get('admin', [AdminController::class, 'index'])->name('admin.index');

Auth::routes([
    'register' => false,
    'reset' => false,
    'verify' => false,
    'confirm' => false,
]);
