<?php

use App\Http\Controllers\Admin\CustomerController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('admin.dashboard');
})->name('dashboard');

Route::resource('customers', CustomerController::class);