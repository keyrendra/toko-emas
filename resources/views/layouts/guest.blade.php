<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Toko Emas') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600;700;800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-white">

    <div class="min-h-screen flex flex-col sm:justify-center items-center 
                bg-gradient-to-b from-white via-white to-yellow-50">

        <!-- Header Brand -->
        <div class="mb-8 text-center">
            <a href="/" class="flex flex-col items-center">

                <!-- Circle Gold Soft -->
                <div class="w-24 h-24 flex items-center justify-center 
                            rounded-full bg-gradient-to-br 
                            from-yellow-300 to-yellow-500 
                            shadow-lg">
                    <span class="text-3xl font-extrabold text-white">
                        TE
                    </span>
                </div>

                <h1 class="mt-4 text-3xl font-extrabold text-gray-800 tracking-wide">
                    TOKO EMAS
                </h1>

                <div class="w-20 h-1 bg-gradient-to-r from-yellow-400 to-yellow-600 rounded-full mt-3"></div>

                <p class="text-gray-500 text-sm mt-2">
                    Emas Putih & Kuning Berkualitas
                </p>
            </a>
        </div>

        <!-- Card Login -->
        <div class="w-full sm:max-w-md px-8 py-8 
                    bg-white shadow-xl rounded-2xl 
                    border border-yellow-200">

            {{ $slot }}

        </div>

        <!-- Footer -->
        <div class="mt-6 text-xs text-gray-400">
            © {{ date('Y') }} Toko Emas — Semua Hak Dilindungi
        </div>

    </div>

</body>
</html>