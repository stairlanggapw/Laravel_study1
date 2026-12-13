<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        @import "tailwindcss";
    </style>
</head>
<body>
    <x-layout>
        <x-slot:title>{{ $title }}</x-slot:title>
        <h class="text-xl">Ini Adalah Halaman Home</h>
    </x-layout>
</body>
</html>