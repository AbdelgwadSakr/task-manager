<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased" style="background: linear-gradient(180deg, #0f172a 0%, #111827 60%, #0f172a 100%); color: #f8fafc;">
        @php
            $currentLocale = app()->getLocale();
        @endphp

        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4"
             style="background: linear-gradient(180deg, #0f172a 0%, #111827 60%, #0f172a 100%);">

            <!-- Language Switcher -->
            <div class="w-full sm:max-w-md flex items-center justify-end gap-2 mb-3">
                <a href="{{ route('locale.switch', 'ar') }}"
                   style="{{ $currentLocale === 'ar' ? 'background-color: #4f46e5; color: #ffffff; border-color: #818cf8;' : 'background-color: rgba(255, 255, 255, 0.06); color: #cbd5e1; border-color: rgba(165, 180, 252, 0.2);' }}"
                   class="px-3 py-1.5 rounded-xl text-xs font-bold border hover:bg-white/10 transition">
                    العربية
                </a>
                <a href="{{ route('locale.switch', 'en') }}"
                   style="{{ $currentLocale === 'en' ? 'background-color: #4f46e5; color: #ffffff; border-color: #818cf8;' : 'background-color: rgba(255, 255, 255, 0.06); color: #cbd5e1; border-color: rgba(165, 180, 252, 0.2);' }}"
                   class="px-3 py-1.5 rounded-xl text-xs font-bold border hover:bg-white/10 transition">
                    English
                </a>
            </div>

            <div class="mb-3">
                <a href="/" class="inline-flex items-center gap-3">
                    <div style="background: linear-gradient(135deg, #4338ca, #2563eb);"
                         class="w-11 h-11 rounded-2xl text-white flex items-center justify-center shadow-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2" />
                        </svg>
                    </div>
                    <span class="text-lg font-extrabold tracking-wide text-white">
                        {{ config('app.name', 'Laravel') }}
                    </span>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-2 px-6 sm:px-8 py-7 overflow-hidden rounded-3xl shadow-2xl"
                 style="background-color: #111827; border: 1px solid rgba(165, 180, 252, 0.18);">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>