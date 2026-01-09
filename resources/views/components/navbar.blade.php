{{-- Navbar Component --}}
<div x-data="navbar()" @click.away="open = false">
    <nav class="fixed top-0 left-0 right-0 z-50 transition-opacity duration-700" :class="visible ? 'opacity-100 pointer-events-auto' : 'opacity-0 pointer-events-none'">
        <div class="absolute inset-0 border-b border-gray-800 bg-gray-900/75 backdrop-blur-xl"></div>
        <div class="container relative flex items-center justify-between h-16 px-4 mx-auto">

            <div class="flex items-center gap-4">
                <!-- Toggler button on small/medium screens -->
                <div class="lg:hidden">
                    <button id="navbar-toggler" type="button" @click="open = !open" class="inline-flex items-center justify-center p-2 text-gray-200 transition border rounded-lg bg-white/5 border-white/10 hover:bg-white/10 hover:border-cyan-500/50" aria-controls="navbar-menu" :aria-expanded="open.toString()" aria-label="Toggle navigation">
                        <img src="{{ asset('img/svg/menu.svg') }}" alt="Menu" class="w-6 h-6">
                    </button>
                </div>

                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="relative inline-flex items-center justify-center p-0.5 overflow-hidden rounded-lg bg-gradient-to-br from-cyan-500 to-purple-500">
                        <div class="flex items-center justify-center transition-all ease-in duration-75 h-10 w-10 rounded-lg bg-slate-900">
                            <img src="{{ asset('img/logos/logo-invert.webp') }}" alt="Logo" class="h-7">
                        </div>
                    </div>
                    <div class="hidden sm:block">
                        <p class="text-sm text-gray-300">Jama Interior</p>
                        <p class="text-xs text-gray-500">Custom Gordyn & interior</p>
                    </div>
                </a>
            </div>

            <!-- Centered menu on lg+; hidden on small/medium screens) -->
            <div id="navbar-menu" class="hidden lg:flex lg:flex-1 lg:justify-center">
                <ul class="flex flex-col items-center font-semibold text-center lg:flex-row lg:space-x-8 xl:space-x-12">
                    @foreach($links as $link)
                        <li>
                            <a href="{{ $link['href'] }}" class="{{ $link['classes'] }}" @if($link['isActive']) aria-current="page" @endif>
                                <span>{{ $link['label'] }}</span>
                                <span class="absolute left-0 -bottom-1 h-0.5 bg-cyan-600 transition-all duration-300 {{ $link['isActive'] ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            @guest
                <!-- Login/Register links -->
                <a href="{{ route('login') }}" class="relative inline-flex items-center justify-center p-0.5 overflow-hidden text-sm font-medium rounded-lg group bg-gradient-to-br from-cyan-500 to-purple-500 group-hover:from-cyan-500 group-hover:to-purple-500 hover:text-white focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800">
                    <span class="relative px-4 py-2 transition-all ease-in duration-75 bg-slate-900 rounded-lg group-hover:bg-transparent leading-5 flex items-center gap-2 font-semibold text-white">
                        <img src="{{ asset('img/svg/login-icon.svg') }}" alt="Login" class="w-5 h-5 translate-y-0.5">
                        Login
                    </span>
                </a>
            @endguest
                
            @auth
                <div class="flex items-center gap-3">
                    <p class="hidden mx-2 font-semibold text-gray-200 sm:block">{{ auth()->user()->name }}</p>
                    <div x-data="{ profileOpen: false }" @click.away="profileOpen = false" class="relative">
                        <button @click="profileOpen = !profileOpen" class="flex items-center justify-center w-10 h-10 transition border-2 border-transparent rounded-full bg-white/5 hover:border-cyan-800">
        {{-- change to dynamic profile picture --}}
                            <img src="{{ asset('img/guest-profile.webp') }}" alt="Profile" class="object-cover w-full h-full rounded-full"/>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="profileOpen" x-transition class="absolute right-0 z-50 mt-2 overflow-hidden border border-gray-800 shadow-2xl w-52 bg-gray-900/95 rounded-xl">
                            <a href="{{ route('Profil') }}" class="flex items-center gap-3 px-4 py-3 text-gray-200 transition hover:bg-white/5">
                                <img src="{{ asset('img/svg/profile-icon.svg') }}" alt="Profile" class="w-5 h-5">
                                Profil
                            </a>
                            @if(auth()->user()->is_admin)
                                <a href="{{ route('admin') }}" class="flex items-center gap-3 px-4 py-3 text-gray-200 transition border-t border-b border-gray-800 hover:bg-white/5">
                                    <img src="{{ asset('img/svg/admin-panel.svg') }}" alt="Admin" class="w-5 h-5">
                                    Admin Panel
                                </a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}" class="block">
                                @csrf
                                <button type="submit" class="flex items-center w-full gap-3 px-4 py-3 text-left text-gray-200 transition hover:bg-red-500/10 hover:text-red-300 cursor-pointer">
                                    <img src="{{ asset('img/svg/logout-icon.svg') }}" alt="Logout" class="w-5 h-5">
                                    Log Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endauth
        </div>
    </nav>

    <!-- Mobile off-canvas menu + backdrop -->
    <div x-show="open" x-transition.opacity class="fixed inset-0 z-40 bg-black/50 lg:hidden" @click="open = false" x-cloak></div>

    <aside x-show="open" x-transition:enter="transition transform duration-200" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition transform duration-150" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="fixed inset-0 left-0 z-50 p-6 overflow-y-auto text-white border-r border-gray-800 w-72 bg-gray-950/95 lg:hidden" x-cloak @click.stop>
        <div class="flex items-center justify-between mb-6">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-lg shadow-lg bg-gradient-to-br from-cyan-500 to-purple-500 shadow-cyan-500/20">
                    <img src="{{ asset('img/logos/logo-invert.webp') }}" alt="Logo" class="h-7">
                </div>
                <div>
                    <p class="text-sm text-gray-200">Jama Interior</p>
                    <p class="text-xs text-gray-500">Bandung</p>
                </div>
            </a>
            <button @click="open = false" class="p-2 text-gray-200 rounded-lg hover:bg-white/5">
                <img src="{{ asset('img/svg/close.svg') }}" alt="Close" class="w-6 h-6">
            </button>
        </div>

        <nav>
            <ul class="space-y-3">
                @foreach($links as $link)
                    <li>
                        <a href="{{ $link['href'] }}" class="{{ $link['mobileClasses'] }} flex items-center justify-between px-3 py-2 rounded-lg hover:bg-white/5 transition" @if($link['isActive']) aria-current="page" @endif>
                            <span>{{ $link['label'] }}</span>
                            <span class="text-xs text-gray-500">→</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </aside>
</div>