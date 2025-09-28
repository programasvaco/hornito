<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

Route::get('/', [OrderController::class, 'index'])->name('welcome');

// Route::get('/', function () {
//     return view('welcome');
// });
