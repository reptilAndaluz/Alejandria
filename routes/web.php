<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AutorController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index'])->name('index');
Route::get('home', [HomeController::class, 'home'])->name('home');
Route::get('home/edit', [HomeController::class, 'edit'])->name('home.edit');
Route::put('home', [HomeController::class, 'update'])->name('home.update');

Route::middleware(['auth', 'admin'])->group(function (): void {
    Route::get('admin', [AdminController::class, 'index'])->name('admin.index');
    Route::resource('autor', AutorController::class)->only(['index', 'create', 'store']);
    Route::resource('libro', LibroController::class)->only(['index', 'create', 'store']);
});

Auth::routes([
    'register' => false,
    'reset' => false,
    'verify' => false,
    'confirm' => false,
]);
