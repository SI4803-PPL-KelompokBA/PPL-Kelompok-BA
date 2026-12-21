<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>CBAM Tracker | Login</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div class="relative flex min-h-screen items-center justify-center overflow-hidden bg-[#064e49] px-4 py-10">

        <div class="absolute -left-32 -top-32 h-96 w-96 rounded-full bg-[#55dfc5] opacity-10 blur-3xl"></div>
        <div class="absolute -bottom-40 -right-32 h-96 w-96 rounded-full bg-[#55dfc5] opacity-10 blur-3xl"></div>

        <div class="relative z-10 w-full max-w-md">

            <div class="mb-7 flex flex-col items-center text-center">
                <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-[#55dfc5] text-[#064e49] shadow-lg">
                    <svg class="h-9 w-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v18m0-18c-4 2-6 5-6 9 0 3 2 5 6 6m0-15c4 2 6 5 6 9 0 3-2 5-6 6"/>
                    </svg>
                </div>

                <h1 class="text-2xl font-bold tracking-wide text-white">
                    CBAM Tracker
                </h1>

                <p class="mt-2 text-sm text-emerald-200">
                    Carbon Emission Monitoring System
                </p>
            </div>

            <div class="w-full overflow-hidden rounded-2xl border border-white/10 bg-white px-6 py-8 shadow-2xl sm:px-9">
                {{ $slot }}
            </div>

            <div class="mt-6 text-center">
                <p class="text-xs text-emerald-200/70">
                    &copy; {{ date('Y') }} CBAM Tracker. All rights reserved.
                </p>
            </div>

        </div>
    </div>
</body>
</html>
