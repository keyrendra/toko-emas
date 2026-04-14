<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'GoldenSystem') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-gray-800">

    <div class="min-h-screen bg-gradient-to-br from-[#FAF9F6] via-white to-[#FDF6E3]">

        {{-- Navigation --}}
        @include('layouts.navigation')

        {{-- Page Heading --}}
        @isset($header)
            <header class="bg-white/70 backdrop-blur-md shadow-sm border-b border-[#D4AF37]/20">
                <div class="max-w-7xl mx-auto py-6 px-6 lg:px-8">
                    <h1 class="text-2xl font-bold text-gray-800 tracking-wide">
                        {{ $header }}
                    </h1>
                </div>
            </header>
        @endisset

        {{-- Page Content --}}
        <main class="py-10 px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div class="bg-white/80 backdrop-blur-md rounded-2xl shadow-lg p-8 border border-[#D4AF37]/20">
                    {{ $slot }}
                </div>
            </div>
        </main>

    </div>

</body>
</html>
