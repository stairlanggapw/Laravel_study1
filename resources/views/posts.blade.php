<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite('resources/css/app.css')
</head>
<body>
    <x-layout>
        <x-slot:title>{{ $title }}</x-slot:title>
        
        @foreach ( $posts as $post )
            <article class="py-8 max-w-md border-b border-gray-300">
                <a href="/post/{{ $post['slug'] }}">
                    <h2 class="mb-1 text-xl font-bold text-gray-900 hover:underline">{{ $post['title'] }}</h2>
                </a>
                <div>
                    by <a href="/authors/{{ $post->author->username }}" class="text-base text-gray-500 hover:underline">{{ $post->author->name }}</a> in <a href="/categories/{{ $post->category->slug }}" class="text-base text-gray-500 hover:underline">{{ $post->category->name }}</a> | {{ $post->created_at->diffForHumans() }}
                </div>
                <p class="my-4 font-light">
                    {{ Str::limit($post['texts'], 100) }}
                </p>
                <a href="/post/{{ $post['slug'] }}" class="font-medium text-blue-500 hover:underline">Readmore &raquo;</a>
            </article>
        @endforeach

    </x-layout>
</body>
</html>