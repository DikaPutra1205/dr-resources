<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'DR.Resources') }}</title>

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            :root {
                --bg-main: #FAF5EA; /* Logo Krem */
                --bg-card: #FFFFFF;
                --border-color: #E8DDC9;
                --text-main: #0E3D40; /* Logo Teal */
                --color-primary: #2BB673; /* Logo Leaf Green */
                --color-primary-dark: #22995e;
            }

            body {
                background-color: var(--bg-main);
                color: var(--text-main);
                font-family: 'Plus Jakarta Sans', sans-serif;
            }

            h1, h2, h3, h4, h5, h6 {
                font-family: 'Outfit', sans-serif;
            }
        </style>
    </head>
    <body class="antialiased min-h-screen flex items-center justify-center p-4">
        <div class="w-full sm:max-w-md">
            <!-- Branding Header -->
            <div class="text-center mb-8">
                <img src="{{ asset('drrs.jpeg') }}" alt="Logo" class="w-14 h-14 rounded-2xl object-cover shadow-md mx-auto mb-3">
                <h2 class="text-2xl font-bold text-[#0E3D40] tracking-tight">DR.Resources</h2>
                <p class="text-xs text-[#5C6E6E] font-semibold mt-1">Sistem Manajemen Stok & Transaksi Rise of Kingdoms</p>
            </div>

            <!-- Login Card -->
            <div class="bg-white border border-[#E8DDC9] rounded-2xl shadow-xl shadow-[#0E3D40]/5 p-8">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
