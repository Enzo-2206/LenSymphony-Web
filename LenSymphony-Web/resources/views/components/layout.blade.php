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

<main class="flex-grow relative z-10 pt-20"> {{ $slot }}

</main>

<x-footer />

</body>
</html>
