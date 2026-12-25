<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $post->title }}</title>
    @vite('resources/css/app.css')
</head>

<body>
    <x-navbar></x-navbar>

    <article class="ml-8 mt-20 py-8 max-w-md min-h-dvh">
        <h2 class="mb-1 text-xl font-bold text-gray-900">
            {{ $post->title }}
        </h2>

        <div class="text-gray-500">
            <a href="#" class="hover:underline">
                {{ $post->author->name }}
            </a>
            |
            {{ $post->created_at->format('d M Y') }}
        </div>

        <p class="my-4 font-light">
            {{ $post->texts }}
        </p>

        <a href="/blog" class="font-medium text-blue-500 hover:underline">
            &laquo; Back to Blog
        </a>
    </article>

    <x-footer></x-footer>
</body>

</html>
