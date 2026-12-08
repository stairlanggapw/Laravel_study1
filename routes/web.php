<?php
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('blog');
})->name('blog');

Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');


