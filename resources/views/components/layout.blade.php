<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Blog</title>
    <style>
        @import "tailwindcss";
    </style>
</head>
<body class="h-full">
    <div class="min-h-full">
        <x-navbar></x-navbar>
        <h1 class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8 font-bold text-3xl">{{ $title }}</h1>

        <main>
            <div class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8">
                {{ $slot }}
            </div>
        </main>
        
        <x-footer></x-footer>
    </div>
</body>
</html>