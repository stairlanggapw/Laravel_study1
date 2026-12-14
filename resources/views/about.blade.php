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
        <p class="text-xl">Ini Adalah Halaman About</p>
    </x-layout>
</body>
</html>