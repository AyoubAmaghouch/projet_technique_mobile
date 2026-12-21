<?php

use App\Http\Controllers\sommecontroller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/somme/{x}/{y}', [sommecontroller::class, 'index'])->name('somme');
