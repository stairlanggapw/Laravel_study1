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

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($posts as $post)
                <div class="bg-neutral-primary-soft block max-w-sm p-6 border border-default rounded-base shadow-xs">
                    <h5 class="mb-3 text-2xl font-semibold tracking-tight text-heading leading-8">
                        {{ $post['slug'] }}
                    </h5>

                    <p class="text-body mb-6">
                        {{ Str::limit($post['texts'], 100) }}
                    </p>

                    <div>
                        <a href="/post/{{ $post['slug'] }}"
                            class="inline-flex items-center bg-blue-700 text-white box-border rounded-lg border border-transparent hover:bg-blue-900 shadow-xs font-medium text-sm px-4 py-2.5">
                            Read more

                            <svg class="w-4 h-4 ms-1.5 rtl:rotate-180 -me-0.5" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M19 12H5m14 0-4 4m4-4-4-4" />
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

    </x-layout>
</body>

</html>
