<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Tunisian Eats') }}</title>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">
        {{-- Corrigé : le fichier s'appelle cdn.min.js (et non cdn.min.min.js, qui n'existe pas) --}}
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            @isset($header)
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-3 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
            @endisset

            @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                 class="fixed top-20 right-5 bg-green-600 text-white px-6 py-4 rounded-xl shadow-2xl z-[100] flex items-center gap-3 border-b-4 border-green-800">
                <span class="text-xl">✅</span>
                <div>
                    <p class="font-black leading-none">Succès !</p>
                    <p class="text-sm opacity-90">{{ session('success') }}</p>
                </div>
                <button @click="show = false" class="ml-4 text-white hover:text-gray-200">✕</button>
            </div>
            @endif

            @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)"
                 class="fixed top-20 right-5 bg-red-600 text-white px-6 py-4 rounded-xl shadow-2xl z-[100] flex items-center gap-3 border-b-4 border-red-800">
                <span class="text-xl">⚠️</span>
                <p class="text-sm">{{ session('error') }}</p>
                <button @click="show = false" class="ml-4 text-white hover:text-gray-200">✕</button>
            </div>
            @endif

            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
