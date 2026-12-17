<?php

use App\Models\Post;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('posts', ['title' => "Blog", "posts" => Post::all()]);
});

Route::get('/post/{post:slug}', function (Post $post) {

    // $post = Post::find($id);

    return view('post', ["title" => "Single Post", "post" => $post]);
});

Route::get('/kontak', function () {
    return view('kontak', ['title' => "Kontak"]);
});

Route::get('/about', function (){
    return view('about', ['title' => "About"]);
});
