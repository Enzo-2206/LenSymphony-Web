<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LenSymphony</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#121212] text-white flex flex-col min-h-screen font-sans antialiased">

<x-header />

<main class="flex-grow flex items-start justify-center px-6 pt-40">
    <div class="w-full max-w-4xl">
        {{ $slot }}
    </div>
</main>

<x-footer />

</body>
</html>
