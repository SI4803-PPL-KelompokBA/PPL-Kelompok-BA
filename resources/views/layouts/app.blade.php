<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'CBAM Tracker') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    @auth
        <div class="min-h-screen bg-[#f1f7f5] lg:pl-[220px]">
            @include('layouts.sidebar')

            <div class="min-w-0">
                @isset($header)
                    <header class="border-b border-emerald-100 bg-[#f1f7f5] px-5 pb-4 pt-20 sm:px-8 lg:px-8 lg:pt-7">
                        {{ $header }}
                    </header>
                @endisset

                <main class="min-h-screen px-5 pb-8 sm:px-8 lg:px-8">
                    {{ $slot }}
                </main>
            </div>
        </div>
    @else
        <main>
            {{ $slot }}
        </main>
    @endauth
</body>
</html>