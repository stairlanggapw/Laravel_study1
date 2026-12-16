<?php

namespace App\Models;

use Illuminate\Support\Arr;

class Post 
{
    public static function all()
    {
        return [
            [
                'id' => 1,
                'title' => 'Title of Article 1',
                'author' => 'Stefanus Airlangg Putra Widyantoro',
                'texts' => 'Lorem ipsum dolor, sit amet consectetur adipisicing elit. A voluptatibus quod perferendis reprehenderit ullam, autem animi placeat tempora, incidunt et quas aspernatur sint fuga ipsam asperiores quidem, repellat ducimus consequatur!'
            ],
            [
                'id' => 2,
                'title' => 'Title of Article 2',
                'author' => 'Stefanus Airlangg Putra Widyantoro',
                'texts' => 'Lorem ipsum dolor sit, amet consectetur adipisicing elit. Odit saepe delectus molestiae aut vel fuga, quasi magni assumenda modi, numquam, animi quidem quisquam quam vero harum accusamus repellendus. Voluptatum, natus?'
            ]
        ];
    }

    public static function find($id): array
    {
        return Arr::first(static::all(), function ($post) use ($id){
            return $post['id'] == $id; 
        });

        if(! $post){
            abort(404);
        }

        return $post;
    }
}