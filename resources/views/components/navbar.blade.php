{{-- Navbar Component --}}
<nav x-data="navbar()" @click.away="open = false" :class="visible ? 'opacity-100 pointer-events-auto' : 'opacity-0 pointer-events-none'" class="fixed top-0 left-0 right-0 bg-gray-900/70 text-gray-400 z-50 backdrop-blur-sm transition-opacity duration-800">
    <div class="container mx-auto px-4 flex items-center justify-between h-14">
        <a href="/" class="flex items-center">
            <img src="img/logo-invert.webp" alt="Logo" class="h-11 transform transition-transform duration-150 hover:scale-95">
        </a>

        <!-- Centered menu on md+; hidden on small screens (toggler controls visibility) -->
        <div id="navbar-menu" class="hidden md:flex md:flex-1 md:justify-center transition-all duration-200 ease-out">
            <ul class="flex flex-col md:flex-row md:space-x-12 items-center text-center font-bold">
                @foreach($links as $link)
                    <li>
                        <a href="{{ $link['href'] }}" class="{{ $link['classes'] }}" @if($link['isActive']) aria-current="page" @endif>
                        {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>


    <!-- Mobile off-canvas menu + backdrop -->
    
    <!-- Backdrop -->
    <div x-show="open" x-transition.opacity class="fixed inset-0 bg-black/40 z-40 md:hidden" @click="open = false" x-cloak></div>

        <!-- Panel -->
        <aside x-show="open" x-transition:enter="transition transform duration-200" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition transform duration-150" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="fixed inset-y-0 left-0 w-64 bg-gray-900 text-white z-50 md:hidden p-6 overflow-y-auto" x-cloak @click.stop>
            <div class="flex items-center justify-between mb-6">
                <a href="/" class="flex items-center">
                    <img src="img/logo-invert.webp" alt="Logo" class="h-10">
                </a>
                <button @click="open = false" class="p-2 rounded-md text-gray-200 hover:bg-gray-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <nav>
                <ul class="space-y-3">
                    @foreach($links as $link)
                        <li>
                            <a href="{{ $link['href'] }}" class="{{ $link['mobileClasses'] }}" @if($link['isActive']) aria-current="page" @endif>{{ $link['label'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </aside>

        <!-- Right: mobile toggler -->
        <div class="md:hidden ml-4">
            <button id="navbar-toggler" type="button" @click="open = !open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-200 hover:bg-gray-800" aria-controls="navbar-menu" :aria-expanded="open.toString()" aria-label="Toggle navigation">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
        </div>
    </div>
</nav>


    <!-- Tailwind-based bottom fixed bar (Whatsapp) -->
    <nav class="fixed bottom-0 left-0 right-0 bg-emerald-600 text-white z-40" data-aos="fade-up">
        <div class="container mx-auto px-4">
        <ul class="flex w-full">
        <li class="w-full"><a href="https://wa.me/85861256540" target="_blank" class="block w-full text-center py-2 font-bold">Whatsapp</a></li>
        </ul>
        </div>
    </nav>