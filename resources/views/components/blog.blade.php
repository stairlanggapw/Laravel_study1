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
    <div class="flex text-white min-h-screen justify-center items-center">
        <div class="w-full max-w-4xl px-6 py-12">
            <h1 class="text-center font-bold text-4xl mb-5">Selamat Datang Di Blog Kita</h1>
            <p class="text-center text-lg mb-10">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-30 place-items-center ">
                <div class="w-[450px]">
                    <img class="w-full h-250px border-3 border-#9898 mb-4" src="{{ asset('img/Forza Horizon 4 03_09_2026 16_50_37.png')  }}" alt="gambar 1">
                    <h2>Blog ke satu</h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                </div>

                <div class="w-[450px]">
                    <img class="w-full h-250px border-3 border-#9898 mb-4" src="{{ asset('img/Forza Horizon 4 02_09_2026 20_08_01.png') }}" alt="gambar 2">
                    <h2>Blog ke dua</h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>