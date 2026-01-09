<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Toko Gorden & Interior Terlengkap di Bandung</title>
    <link rel="icon" href="{{ asset('img/logos/logo-invert.webp') }}" type="image/x-icon">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-900 text-white">
    @props(['showNav' => true, 'showFooter' => true])

    <div aria-hidden="true" class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute w-96 h-96 bg-gradient-to-br from-cyan-500 to-purple-500 blur-3xl opacity-20 -top-20 -right-20 animate-[pulse_4s_ease-in-out_infinite]"></div>
        <div class="absolute w-96 h-96 bg-gradient-to-br from-purple-500 to-pink-500 blur-3xl opacity-15 -bottom-20 -left-20 animate-[pulse_7s_ease-in-out_infinite]"></div>
        <div class="absolute w-96 h-96 bg-gradient-to-br from-green-500 to-cyan-500 blur-3xl opacity-10 top-24 right-1/4 animate-[pulse_9s_ease-in-out_infinite]"></div>
    </div>

    <!-- Error Alert -->
    <div x-data="{ showError: true }" x-show="showError && {{ session('error') ? 'true' : 'false' }}" x-transition class="fixed top-24 left-4 bg-red-600/20 border border-red-600 text-red-500 px-8 py-6 rounded-lg shadow-lg z-50 max-w-md">
        <div class="flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <img src="{{ asset('img/svg/danger.svg') }}" alt="Alert" class="w-6 h-6 text-red-500">
                <p class="text-lg text-red-500 font-semibold drop-shadow-lg" style="text-shadow: 0 2px 4px rgba(0, 0, 0, 0.8);">{{ session('error') }}</p>
            </div>
            <button @click="showError = false" class="text-red-500 hover:text-red-400 font-bold text-2xl shrink-0">
                ✕
            </button>
        </div>
    </div>

    @if($showNav)
        <x-navbar />
    @endif

    <main class="min-h-screen">
        {{ $slot }}
    </main>

    @if($showFooter)
        <x-footer />
    @endif
</body>
</html>