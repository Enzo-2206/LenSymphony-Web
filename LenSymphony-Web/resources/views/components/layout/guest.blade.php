<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'LenSymphony') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="font-sans bg-black text-white min-h-screen flex flex-col">

{{-- Conteneur principal --}}
<div class="flex-grow flex items-center justify-center px-4 relative z-10">

    {{-- Carte centrale (Style Sombre pour LenSymphony) --}}
    <div class="w-full max-w-md bg-[#181818] border border-white/10 text-white p-8 rounded-xl shadow-2xl mt-10">

        {{-- Logo ou Titre au dessus --}}
        <div class="text-center mb-6">
            <span class="text-2xl font-bold tracking-tight">LenSymphony</span>
        </div>

        {{-- Le contenu dynamique --}}
        {{ $slot }}

    </div>
    <div class="mt-8 text-center text-gray-500 text-xs">
        <p>&copy; {{ date('Y') }} LenSymphony.</p>
    </div>
</div>

</body>
</html>
