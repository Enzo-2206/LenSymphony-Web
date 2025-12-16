<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LenSymphony</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="bg-[#121212] text-white flex flex-col min-h-screen font-sans antialiased">

{{-- Attention : Assure-toi que le composant x-header existe --}}
<x-header />

<main class="flex-grow flex items-center justify-center px-6 pt-24">
    {{ $slot }}
</main>

<x-footer />

</body>
</html>
