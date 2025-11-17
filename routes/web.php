<?php

use App\Http\Controllers\MtrKendaraanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('mtrKendaraan', MtrKendaraanController::class);
