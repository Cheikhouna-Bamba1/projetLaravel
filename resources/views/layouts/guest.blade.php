<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-outfit text-charcoal antialiased bg-premium selection:bg-indigo-100 selection:text-indigo-900">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-12 sm:pt-0">
            <div class="mb-12 transition-transform hover:scale-110 duration-500">
                <a href="/" class="group flex flex-col items-center gap-2">
                    <span class="font-playfair text-5xl font-black tracking-tighter text-charcoal group-hover:text-indigo-600 transition-colors">K&B</span>
                    <span class="font-outfit text-xs font-bold uppercase tracking-[0.4em] text-charcoal/40">Studio.</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md px-8 py-12 bg-white rounded-[48px] shadow-[0_40px_100px_-20px_rgba(0,0,0,0.08)] border border-charcoal/5 overflow-hidden mx-4">
                {{ $slot }}
            </div>
            
            <div class="mt-12">
                <a href="/" class="text-[10px] font-bold uppercase tracking-widest text-charcoal/40 hover:text-charcoal transition-colors flex items-center gap-2">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Retour à l'accueil
                </a>
            </div>
        </div>
    </body>
</html>
