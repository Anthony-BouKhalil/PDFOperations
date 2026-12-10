<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pdf-workspace');
})->name('pdf.home');
