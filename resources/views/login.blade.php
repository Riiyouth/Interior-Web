<x-layout :showNav="false" :showFooter="false">
<section class="relative flex items-center justify-center min-h-screen px-6 py-12 overflow-hidden bg-slate-900">
    <!-- Gradient Blob -->
    <div class="absolute inset-0">
        <div class="absolute w-[800px] h-[600px] bg-linear-to-br from-cyan-500 to-purple-500 blur-[150px] opacity-30 -top-32 -left-20"></div>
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

    <div class="relative flex items-start w-full max-w-6xl gap-20" x-data="loginPage()">
        
        <!-- SIGN IN FORM -->
        <section id="signIn" 
            class="z-10 w-full max-w-md p-8 transition-all duration-500 ease-in-out border border-gray-800 rounded-lg shadow-lg bg-gray-950/50 backdrop-blur-md"
            :class="isSignIn ? 'translate-y-0 opacity-100' : 'translate-y-full opacity-0 pointer-events-none'">
            <h2 class="mb-2 text-3xl font-semibold text-white">Sign in To Jama Interior</h2>
            <p class="mb-8 text-sm text-gray-400">Belum memiliki akun? <span @click="toggleForm(false)" class="cursor-pointer text-cyan-500 hover:underline">Sign up disini</span></p>

            @if (session('success'))
                <div class="mb-6 p-4 text-sm text-green-400 bg-green-900/20 border border-green-500 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('loginSubmit') }}" class="space-y-6" x-data="loginForm('{{ old('email', '') }}')" novalidate>
                @csrf
                <!-- Floating Label Email -->
                <div class="relative">
                    <input type="email" name="email" id="email" placeholder="Contoh@gmail.com" required
                        x-model="email"
                        x-ref="loginEmail"
                        @keydown.enter.prevent="$refs.loginPassword.focus()"
                        @keydown.arrow-down.prevent="$refs.loginPassword.focus()"
                        class="w-full px-4 pt-4 pb-4 text-sm text-white bg-transparent border rounded-lg peer focus:outline-none focus:border-2 focus:placeholder-transparent"
                        :class="emailInvalid ? 'border-red-500' : 'border-white/50'">
                    <label for="email" 
                        class="absolute left-4 top-1/2 -translate-y-1/2 text-transparent text-sm transition-all duration-200 pointer-events-none peer-focus:-top-0.5 peer-focus:text-gray-400 peer-focus:bg-[#152039] peer-focus:px-1 peer-[:not(:placeholder-shown)]:-top-0.5 peer-[:not(:placeholder-shown)]:text-gray-300 peer-[:not(:placeholder-shown)]:bg-[#152039] peer-[:not(:placeholder-shown)]:px-1">
                        Masukan Email
                    </label>
                    <p x-show="emailInvalid" class="mt-1 text-xs text-red-400">Format email tidak valid</p>
                    @error('email')
                        <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Floating Label Password -->
                <div class="relative">
                    <input :type="showPassword ? 'text' : 'password'" name="password" id="password" placeholder=" " required
                        x-model="password"
                        x-ref="loginPassword"
                        @keydown.arrow-up.prevent="$refs.loginEmail.focus()"
                        class="w-full px-4 pt-4 pb-4 pr-12 text-sm text-white bg-transparent border rounded-lg peer focus:outline-none focus:border-2"
                        :class="passwordInvalid ? 'border-red-500' : 'border-white/50'">
                    <label for="password" 
                        class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm transition-all duration-200 pointer-events-none peer-focus:-top-0.5 peer-focus:bg-[#152039] peer-focus:px-1 peer-[:not(:placeholder-shown)]:-top-0.5 peer-[:not(:placeholder-shown)]:text-gray-300 peer-[:not(:placeholder-shown)]:bg-[#152039] peer-[:not(:placeholder-shown)]:px-1">
                        Password
                    </label>
                    <button type="button" @click="togglePassword()" class="absolute text-gray-400 -translate-y-1/2 right-3 top-1/2 hover:text-white focus:outline-none">
                        <img :src="showPassword ? '{{ asset('img/svg/eye-off.svg') }}' : '{{ asset('img/svg/eye.svg') }}'" alt="Toggle password" class="w-5 h-5">
                    </button>
                    <p x-show="passwordInvalid" class="mt-1 text-xs text-red-400">Password minimal 8 karakter</p>
                    @error('password')
                        <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 text-gray-400">
                        <input type="checkbox" name="remember" class="accent-gray-500">
                        Ingat saya
                    </label>
                    
                    <a href="{{ route('password.request') }}" class="text-cyan-500 hover:underline">Lupa password?</a>
                </div>

                <button type="submit"
                    class="w-full py-3 text-sm font-medium text-white transition rounded-lg bg-cyan-600 hover:bg-cyan-700 disabled:opacity-50 disabled:cursor-not-allowed"
                    :disabled="emailInvalid || !email || passwordInvalid || !password">
                    Sign In
                </button>
            </form>

            <!-- Divider -->
            <div class="flex items-center gap-4 my-6">
                <div class="h-px bg-gray-700 grow"></div>
                <span class="text-xs tracking-wider text-gray-400 uppercase">Or</span>
                <div class="h-px bg-gray-700 grow"></div>
            </div>

            <!-- Google Button -->
            <button class="flex items-center justify-center w-full gap-3 py-3 text-sm font-medium text-white transition rounded-lg bg-slate-700 hover:bg-slate-800">
                <img src="{{ asset('img/svg/google.svg') }}" alt="Google" class="w-5 h-5">
                Lanjutkan dengan Google
            </button>
        </section>

        <!-- SIGN UP FORM -->
        <section id="signUp" 
            class="absolute z-10 w-full max-w-md p-8 transition-all duration-500 ease-in-out border border-gray-800 rounded-lg shadow-lg bg-gray-950/50 backdrop-blur-md"
            :class="isSignIn ? '-translate-y-full opacity-0 pointer-events-none' : 'translate-y-0 opacity-100'">
            <h2 class="mb-2 text-3xl font-semibold text-white">Sign up To Jama Interior</h2>
            <p class="mb-8 text-sm text-gray-400">Sudah memiliki akun? <span @click="toggleForm(true)" class="cursor-pointer text-cyan-500 hover:underline">Sign in disini</span></p>
            
            <form method="POST" action="{{ route('register') }}" class="space-y-6" x-data="registerForm('{{ old('username', '') }}','{{ old('email', '') }}')" novalidate>
                @csrf
                <!-- Floating Label Username -->
                <div class="relative">
                    <input type="text" name="username" id="username" placeholder="Nama Pengguna (3-20 karakter)" minlength="3" maxlength="20" required
                        x-model="username"
                        x-ref="signupUsername"
                        @keydown.enter.prevent="$refs.signupEmail.focus()"
                        @keydown.arrow-down.prevent="$refs.signupEmail.focus()"
                        class="w-full px-4 pt-4 pb-4 text-sm text-white bg-transparent border rounded-lg peer focus:outline-none focus:border-2 focus:placeholder-transparent"
                        :class="usernameInvalid ? 'border-red-500' : 'border-white/50'">

                    <label for="username" 
                        class="absolute left-4 top-1/2 -translate-y-1/2 text-transparent text-sm transition-all duration-200 pointer-events-none peer-focus:-top-0.5 peer-focus:text-gray-400 peer-focus:bg-[#152039] peer-focus:px-1 
                        peer-[:not(:placeholder-shown)]:-top-0.5 peer-[:not(:placeholder-shown)]:text-gray-300 peer-[:not(:placeholder-shown)]:bg-[#152039] peer-[:not(:placeholder-shown)]:px-1">
                        Nama Pengguna
                    </label>
                    <p x-show="usernameInvalid" class="mt-1 text-xs text-red-400">Nama pengguna harus 3-20 karakter</p>
                    @error('username')
                        <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Floating Label Email -->
                <div class="relative">
                    <input type="email" name="email" id="email-signup" placeholder="Contoh@gmail.com" required
                        x-model="email"
                        x-ref="signupEmail"
                        @keydown.enter.prevent="$refs.signupPassword.focus()"
                        @keydown.arrow-up.prevent="$refs.signupUsername.focus()"
                        @keydown.arrow-down.prevent="$refs.signupPassword.focus()"
                        class="w-full px-4 pt-4 pb-4 text-sm text-white bg-transparent border rounded-lg peer focus:outline-none focus:border-2 focus:placeholder-transparent"
                        :class="emailInvalid ? 'border-red-500' : 'border-white/50'">
                    <label for="email-signup" 
                        class="absolute left-4 top-1/2 -translate-y-1/2 text-transparent text-sm transition-all duration-200 pointer-events-none peer-focus:-top-0.5 peer-focus:text-gray-400 peer-focus:bg-[#152039] peer-focus:px-1
                        peer-[:not(:placeholder-shown)]:-top-0.5 peer-[:not(:placeholder-shown)]:text-gray-300 peer-[:not(:placeholder-shown)]:bg-[#152039] peer-[:not(:placeholder-shown)]:px-1">
                        Email
                    </label>
                    <p x-show="emailInvalid" class="mt-1 text-xs text-red-400">Format email tidak valid</p>
                    @error('email')
                        <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Floating Label Password -->
                <div class="relative">
                    <input :type="showPassword ? 'text' : 'password'" name="password" id="password-signup" placeholder="Password (Min 8 karakter)" required
                        x-model="password"
                        x-ref="signupPassword"
                        @keydown.enter.prevent="$refs.signupConfirmPassword.focus()"
                        @keydown.arrow-up.prevent="$refs.signupEmail.focus()"
                        @keydown.arrow-down.prevent="$refs.signupConfirmPassword.focus()"
                        class="w-full px-4 pt-4 pb-4 pr-12 text-sm text-white bg-transparent border rounded-lg peer focus:outline-none focus:border-2 focus:placeholder-transparent"
                        :class="passwordInvalid ? 'border-red-500' : 'border-white/50'">

                    <label for="password-signup" 
                        class="absolute left-4 top-1/2 -translate-y-1/2 text-transparent text-sm transition-all duration-200 pointer-events-none peer-focus:-top-0.5 peer-focus:text-gray-400 peer-focus:bg-[#152039] peer-focus:px-1
                        peer-[:not(:placeholder-shown)]:-top-0.5 peer-[:not(:placeholder-shown)]:text-gray-300 peer-[:not(:placeholder-shown)]:bg-[#152039] peer-[:not(:placeholder-shown)]:px-1">
                        Password
                    </label>
                    <button type="button" @click="togglePassword()" class="absolute text-gray-400 -translate-y-1/2 right-3 top-1/2 hover:text-white focus:outline-none">
                        <img :src="showPassword ? '{{ asset('img/svg/eye-off.svg') }}' : '{{ asset('img/svg/eye.svg') }}'" alt="Toggle password" class="w-5 h-5">
                    </button>
                    <p x-show="passwordInvalid" class="mt-1 text-xs text-red-400">Password minimal 8 karakter</p>
                    @error('password')
                        <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Floating Label Confirm Password -->
                <div class="relative">
                    <input :type="showPasswordConfirm ? 'text' : 'password'" name="password_confirmation" id="confirmPassword" placeholder=" " required
                        x-model="confirmPassword"
                        x-ref="signupConfirmPassword"
                        @keydown.arrow-up.prevent="$refs.signupPassword.focus()"
                        class="w-full px-4 pt-4 pb-4 pr-12 text-sm text-white bg-transparent border rounded-lg peer focus:outline-none focus:border-2"
                        :class="confirmInvalid ? 'border-red-500' : 'border-white/50'">
                    <label for="confirmPassword" 
                        class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm transition-all duration-200 pointer-events-none
                        peer-focus:-top-0.5 peer-focus:bg-[#152039] peer-focus:px-1
                        peer-[:not(:placeholder-shown)]:-top-0.5 peer-[:not(:placeholder-shown)]:text-gray-300 peer-[:not(:placeholder-shown)]:bg-[#152039] peer-[:not(:placeholder-shown)]:px-1">
                        Confirm Password
                    </label>
                    <button type="button" @click="togglePasswordConfirm()" class="absolute text-gray-400 -translate-y-1/2 right-3 top-1/2 hover:text-white focus:outline-none">
                        <img :src="showPasswordConfirm ? '{{ asset('img/svg/eye-off.svg') }}' : '{{ asset('img/svg/eye.svg') }}'" alt="Toggle password" class="w-5 h-5">
                    </button>
                    <p x-show="confirmInvalid" class="mt-1 text-xs text-red-400">Password tidak cocok</p>
                    @error('password_confirmation')
                        <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full py-3 text-sm font-medium text-white transition rounded-lg bg-cyan-600 hover:bg-cyan-700 disabled:opacity-50 disabled:cursor-not-allowed"
                    :disabled="usernameInvalid || emailInvalid || passwordInvalid || confirmInvalid || !username || !email || !password || !confirmPassword">
                    Sign up
                </button>
            </form>
        </section>

        <!-- TESTIMONIALS -->
        <section id="hero" class="flex-col hidden space-y-6 md:flex">
            <!-- Card -->
            <div class="flex items-center gap-3 bg-[#141928] px-5 py-4 rounded-full">
                <img src="https://landingfoliocom.imgix.net/store/collection/dusk/images/testimonial/3/avatar-1.png" class="w-10 h-10 rounded-full">
                <p class="text-sm text-gray-300">Lorem ipsum dolor sit amet, consect etur adipiscing elit - <span class="text-gray-400">@jennifer.a</span></p>
            </div>

            <div class="flex items-center gap-3 bg-[#141928] px-5 py-4 rounded-full">
                <img src="https://landingfoliocom.imgix.net/store/collection/dusk/images/testimonial/3/avatar-2.png" class="w-10 h-10 rounded-full">
                <p class="text-sm text-gray-300">I just love how these people build this system - <span class="text-gray-400">@jamescron</span></p>
            </div>

            <div class="flex items-center gap-3 bg-[#141928] px-5 py-4 rounded-full">
                <img src="https://landingfoliocom.imgix.net/store/collection/dusk/images/testimonial/3/avatar-3.png" class="w-10 h-10 rounded-full">
                <p class="text-sm text-gray-300">A must have UI kit for building my landing pages - <span class="text-gray-400">@camerondi</span></p>
            </div>

            <div class="flex items-center gap-3 bg-[#141928] px-5 py-4 rounded-full">
                <img src="https://landingfoliocom.imgix.net/store/collection/dusk/images/testimonial/3/avatar-5.png" class="w-10 h-10 rounded-full">
                <p class="text-sm text-gray-300">Lorem ipsum dolor sit amet, consect etur adipiscing elit - <span class="text-gray-400">@martina</span></p>
            </div>
        </section>

    </div>
</section>
</x-layout>