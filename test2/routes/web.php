<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\sommecontrollers;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/somme/{x}/{y}', [sommecontrollers::class, 'index'])->name('somme');
