<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Toko Gorden & Interior Terlengkap di Bandung</title>
    <link rel="icon" href="img/logo-invert.webp" type="image/x-icon">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.15.2/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-900 text-white">
    <x-navbar></x-navbar>
    <main class="min-h-screen">
        {{ $slot }}
    </main>
    <x-footer></x-footer>
</body>
</html>