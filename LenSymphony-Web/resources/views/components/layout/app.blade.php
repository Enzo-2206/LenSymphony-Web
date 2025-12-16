<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'LenSymphony') }}</title>

    {{-- C'est cette ligne qui charge le style CSS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans bg-black text-white min-h-screen flex flex-col justify-between">

{{-- Navbar (Header) --}}
<x-header />

{{-- Contenu de la page (Slot) --}}
<main class="flex-grow pt-24 pb-12 px-4">
    {{ $slot }}
</main>

{{-- Footer --}}
<x-footer />

</body>
</html>
