<?php
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('blog', ['title' => "Home"]);
})->name('blog');

Route::get('/kontak', function () {
    return view('kontak', ['title' => "Kontak"]);
})->name('kontak');

Route::get('/about', function (){
    return view('about', ['title' => "About"]);
})->name('about');
