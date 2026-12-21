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
    <nav class="flex justify-between content-center bg-gray-800 text-white px-6 py-4 border-b-2 border-b-white">
        <h2 class="font-bold text-xl">Blog Kita.</h2>
        <ul class="flex gap-8">
            <li><a href="{{ url('/') }}" class="{{ request()->is('/') ? 'bg-gray-900 text-white' : 'hover:bg-gray-700 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium">Blog</a></li>
            <li><a href="{{ url('/about') }}" class="{{ request()->is('about') ? 'bg-gray-900 text-white' : 'hover:bg-gray-700 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium">About</a></li>
            <li><a href="{{ url('/kontak') }}" class="{{ request()->is('kontak') ? 'bg-gray-900 text-white' : 'hover:bg-gray-700 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium">Kontak</a></li>
        </ul>
    </nav>
</body>
</html>

