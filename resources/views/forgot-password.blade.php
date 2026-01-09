<x-layout :showNav="false" :showFooter="false">
    <section class="relative flex items-center justify-center min-h-screen px-6 py-12">
        <div class="w-full max-w-md p-8 border border-gray-800 rounded-lg bg-gray-950/50 backdrop-blur-md">
            <h2 class="mb-2 text-2xl font-semibold text-white">Reset Password</h2>
            <p class="mb-6 text-sm text-gray-400">Masukkan email Anda untuk menerima link reset password</p>

            @if (session('status'))
                <div class="mb-4 p-4 text-sm text-green-400 bg-green-900/20 border border-green-500 rounded-lg">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                @csrf
                <div class="relative">
                    <input type="email" name="email" placeholder="Email" required
                        class="w-full px-4 py-3 text-white bg-transparent border border-white/50 rounded-lg focus:outline-none focus:border-cyan-500">
                    @error('email')
                        <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full py-3 text-sm font-medium text-white transition rounded-lg bg-cyan-600 hover:bg-cyan-700">
                    Kirim Link Reset
                </button>

                <a href="{{ route('login') }}" class="block text-center text-sm text-cyan-500 hover:underline">Kembali ke Sign In</a>
            </form>
        </div>
    </section>
</x-layout>