<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? 'PAMSIMAS Portal Pelanggan' }}</title>
        
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />

        <!-- Tailwind CSS (via CDN for simplicity, since Vite needs to be compiled) -->
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            body { font-family: 'Inter', sans-serif; }
        </style>

        @livewireStyles
    </head>
    <body class="bg-gray-100 min-h-screen text-gray-900">
        <header class="bg-blue-600 shadow">
            <div class="max-w-5xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <h1 class="text-3xl font-bold text-white">PAMSIMAS "SUMBER MAKMUR"</h1>
                <p class="text-blue-200 mt-1">Portal Pelayanan Pelanggan Mandiri</p>
            </div>
        </header>

        <main class="max-w-5xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
            {{ $slot }}
        </main>
        
        <footer class="text-center py-6 text-gray-500 text-sm mt-8">
            &copy; {{ date('Y') }} PAMSIMAS Sumber Makmur. All rights reserved. <br>
            <a href="/admin" class="text-blue-500 hover:underline">Login Petugas</a>
        </footer>

        @livewireScripts
    </body>
</html>
