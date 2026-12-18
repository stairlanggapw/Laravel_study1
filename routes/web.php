<?php

use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('posts', ['title' => "Blog View", "posts" => Post::all()]);
});

Route::get('/post/{post:slug}', function (Post $post) {
    return view('post', ["title" => "Single Post", "post" => $post]);
});

Route::get('/authors/{user}', function (User $user) {
    return view('posts', ["title" => "Article by ". $user->name, "posts" => $user->posts]);
});

Route::get('/kontak', function () {
    return view('kontak', ['title' => "Kontak"]);
});

Route::get('/about', function (){
    return view('about', ['title' => "About"]);
});
