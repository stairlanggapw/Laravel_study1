<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', ['title' => "Home"]);
});

Route::get('/blog', function () {
    return view('posts', ['title' => "Blog View", "posts" => Post::all()]);
});

Route::get('/post/{post:slug}', function (Post $post) {
    return view('post', ["title" => "Single Post", "post" => $post]);
});

Route::get('/authors/{user:username}', function (User $user) {
    return view('posts', ["title" => count($user->posts) . " Article by " . $user->name, "posts" => $user->posts]);
});

Route::get('/categories/{category:slug}', function (Category $category) {
    return view('posts', ["title" => "Article in: " . $category->name, "posts" => $category->posts]);
});

Route::get('/about', function () {
    return view('about', ['title' => "About"]);
});

Route::get('/pricing', function () {
    return view('pricing', ['title' => "Home"]);
});

Route::get('/kontak', function () {
    return view('kontak', ['title' => "Kontak"]);
});

