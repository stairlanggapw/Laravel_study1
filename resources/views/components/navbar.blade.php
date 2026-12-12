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
    <nav class="flex justify-between content-center bg-gray-700 text-white px-6 py-4 border-y border-y-white">
        <h2>Blog Kita.</h2>
        <ul class="flex gap-4">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="{{ url('/kontak') }}">Kontak</a></li>
        </ul>
    </nav>
</body>
</html>

