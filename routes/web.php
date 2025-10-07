<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('beranda');
})->name('beranda');

Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');

Route::get('/program', function () {
    return view('program');
})->name('program');

Route::get('/alumni', function () {
    return view('alumni');
})->name('alumni');

Route::get('/hubungi', function () {
    return view('hubungi');
})->name('hubungi');
