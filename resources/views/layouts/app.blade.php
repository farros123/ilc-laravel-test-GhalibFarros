<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts: Using Outfit & Inter for a highly modern startup feel -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">

        <style>
            body { font-family: 'Inter', sans-serif; }
            h1, h2, h3, h4, h5, h6, .outfit-font { font-family: 'Outfit', sans-serif; }
            
            /* Gradient background mesh */
            .bg-mesh {
                background-color: #f8fafc;
                background-image: 
                    radial-gradient(at 0% 0%, hsla(253,16%,7%,0) 0, transparent 50%), 
                    radial-gradient(at 50% 0%, hsla(225,39%,30%,0) 0, transparent 50%), 
                    radial-gradient(at 100% 0%, hsla(339,49%,30%,0) 0, transparent 50%);
            }
            .bg-blobs {
                position: fixed;
                top: 0; left: 0; right: 0; bottom: 0;
                z-index: -1;
                background: 
                    radial-gradient(circle at 15% 50%, rgba(99, 102, 241, 0.08), transparent 25%),
                    radial-gradient(circle at 85% 30%, rgba(168, 85, 247, 0.08), transparent 25%);
            }
        </style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-800 selection:bg-indigo-500 selection:text-white">
        <div class="bg-blobs"></div>
        <div class="min-h-screen bg-transparent relative">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="glass-panel sticky top-16 z-30 mb-8 border-b-0 border-x-0 !bg-white/40">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="pb-16 relative z-10">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
