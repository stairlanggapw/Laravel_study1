<?php
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('posts', ['title' => "Blog", "posts" => [
        [
            'id' => 1,
            'title' => 'Title of Article One',
            'author' => 'Stefanus Airlangga Putra Widyantoro',
            'texts' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptate illum beatae ducimus cum voluptates quis tenetur quibusdam maiores? Aspernatur corrupti consectetur animi tempore nihil excepturi ipsam eligendi dolore reprehenderit eveniet.'
        ],
        [
            'id' => 2,
            'title' => 'Title of Article Two',
            'author' => 'Stefanus Airlangga Putra Widyantoro',
            'texts' => 'Lorem, ipsum dolor sit amet consectetur adipisicing elit. Explicabo harum est accusamus, assumenda omnis aliquam recusandae incidunt id voluptatum ipsam in optio minima voluptatem dolores ipsum! Ipsam eaque praesentium officiis!'
        ]
    ]]);
});

Route::get('/post/{id}', function ($id) {
    $posts = [
        [
            'id' => 1,
            'title' => 'Title of Article One',
            'author' => 'Stefanus Airlangga Putra Widyantoro',
            'texts' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptate illum beatae ducimus cum voluptates quis tenetur quibusdam maiores? Aspernatur corrupti consectetur animi tempore nihil excepturi ipsam eligendi dolore reprehenderit eveniet.'
        ],
        [
            'id' => 2,
            'title' => 'Title of Article Two',
            'author' => 'Stefanus Airlangga Putra Widyantoro',
            'texts' => 'Lorem, ipsum dolor sit amet consectetur adipisicing elit. Explicabo harum est accusamus, assumenda omnis aliquam recusandae incidunt id voluptatum ipsam in optio minima voluptatem dolores ipsum! Ipsam eaque praesentium officiis!'
        ]
    ];

    $post = Arr::first($posts, function ($post) use ($id){
       return $post['id'] == $id; 
    });

    return view('post', ["title" => "Single Post", "post" => $post]);
});

Route::get('/kontak', function () {
    return view('kontak', ['title' => "Kontak"]);
});

Route::get('/about', function (){
    return view('about', ['title' => "About"]);
});
