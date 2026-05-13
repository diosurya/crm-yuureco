<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} – CRM</title>

        <!-- Favicon -->
        <link rel="icon" type="image/webp" href="https://www.yuureco.co.id/storage/2024-08-09-66b5d47e0f609.webp">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            brand: '#6e4700',
                        },
                        fontFamily: {
                            sans: ['Figtree', 'sans-serif'],
                        },
                    }
                }
            }
        </script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gray-50">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div class="mb-6 transition-transform hover:scale-105 duration-300">
                <a href="/">
                    <img src="https://www.yuureco.co.id/storage/2024-07-17-6697d4f337910-3.webp" alt="Yuureco Logo" class="h-16 w-auto">
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-2 px-8 py-10 bg-white shadow-xl shadow-gray-200/50 overflow-hidden sm:rounded-2xl border border-gray-100">
                {{ $slot }}
            </div>
            
            <div class="mt-8 text-center text-gray-400 text-xs font-medium">
                &copy; {{ date('Y') }} Yuureco CRM. All rights reserved.
            </div>
        </div>
    </body>
</html>
