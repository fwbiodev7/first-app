<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', DashboardController::class);
Route::get("/dashboard", [App\Http\Controllers\DashboardController::class, '__invoke'])->name('dashboard');