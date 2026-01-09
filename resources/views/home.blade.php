<x-layout>
    <x-carousel />

    <!-- About Section -->
    <section class="relative py-20 px-4">
        <div class="relative container mx-auto max-w-4xl">
            <div class="text-center mb-12">
                <h1 class="text-5xl font-bold text-white mb-4">Toko Gorden & Interior Terlengkap</h1>
                <p class="text-xl text-gray-300 mb-6">Kualitas Premium dengan Harga Terjangkau di Bandung</p>
                <a href="{{ route('produk') }}" class="relative inline-flex items-center justify-center p-0.5 overflow-hidden text-sm font-medium rounded-lg group bg-gradient-to-br from-cyan-500 to-purple-500 group-hover:from-cyan-500 group-hover:to-purple-500 hover:text-white focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800">
                    <span class="relative px-8 py-4 transition-all ease-in duration-75 bg-slate-900 rounded-lg group-hover:bg-transparent leading-5 flex items-center gap-3 font-semibold text-white">
                        Lihat Koleksi Produk
                        <img src="{{ asset('img/svg/arrow-right.svg') }}" alt="Arrow" class="w-5 h-5">
                    </span>
                </a>
            </div>

            <div class="bg-black/40 backdrop-blur-lg border border-gray-800 rounded-2xl p-8 mb-12">
                <p class="text-gray-300 text-lg leading-relaxed mb-4">
                    Kami adalah toko interior terlengkap di Bandung dengan pengalaman lebih dari 10 tahun melayani kebutuhan dekorasi rumah dan kantor Anda. Dengan komitmen terhadap kualitas dan kepuasan pelanggan, kami menyediakan berbagai produk interior berkualitas tinggi dengan harga yang kompetitif.
                </p>
                <p class="text-gray-300 text-lg leading-relaxed">
                    Dari gorden, blind, kitchen set, hingga backdrop dan wall panel, semua tersedia untuk memenuhi kebutuhan Anda. Tim profesional kami siap membantu dengan konsultasi gratis dan pemasangan berkualitas.
                </p>
            </div>
        </div>
    </section>

    {{-- Galeri --}}
    <section id="galeri" class="relative py-20 px-4">
        <div class="relative container mx-auto max-w-6xl">
            <div class="bg-black/40 border border-slate-800 rounded-3xl backdrop-blur-xl px-8 py-12 text-center shadow-[0_20px_60px_-25px_rgba(0,0,0,0.6)]">
                <h2 class="text-4xl font-bold text-white mb-4">Galeri Karya Kami</h2>
                <p class="text-xl text-gray-300 mb-12">
                    Berikut adalah beberapa dokumentasi hasil pemasangan gorden dan interior dari toko kami. Lihat koleksi lengkap untuk inspirasi proyek Anda.
                </p>

                <a href="{{ route('galeri') }}" class="relative inline-flex items-center justify-center p-0.5 overflow-hidden text-sm font-medium rounded-lg group bg-gradient-to-br from-cyan-500 to-purple-500 group-hover:from-cyan-500 group-hover:to-purple-500 hover:text-white focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800">
                    <span class="relative px-8 py-4 transition-all ease-in duration-75 bg-slate-900 rounded-lg group-hover:bg-transparent leading-5 flex items-center gap-3 font-semibold text-white">
                        Lihat Semua Galeri
                        <img src="{{ asset('img/svg/arrow-right.svg') }}" alt="Arrow" class="w-5 h-5">
                    </span>
                </a>
            </div>
        </div>
    </section>

    {{-- Layanan --}}
    <section id="layanan" class="relative py-20 px-4">
        <div class="relative container mx-auto max-w-6xl">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-white mb-4">Layanan Unggulan Kami</h2>
                <p class="text-xl text-gray-300">Gratis Konsultasi • Survey • Pemasangan</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Service Card 1 -->
                <div class="bg-gradient-to-br from-cyan-500/10 to-purple-500/10 border border-cyan-500/50 backdrop-blur-lg rounded-2xl p-8 hover:border-cyan-400 transition-all duration-300 group transform hover:scale-105">
                    <div class="w-16 h-16 bg-cyan-500/20 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <img src="{{ asset('img/svg/check.svg') }}" alt="Check" class="w-8 h-8 text-cyan-400">
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Kualitas Terbaik</h3>
                    <p class="text-gray-300 leading-relaxed">
                        Kami selalu memberikan kualitas terbaik untuk semua aspek mulai dari bahan, jahitan, pemasangan dan layanan pelanggan yang responsif.
                    </p>
                </div>

                <!-- Service Card 2 -->
                <div class="bg-gradient-to-br from-purple-500/10 to-pink-500/10 border border-purple-500/50 backdrop-blur-lg rounded-2xl p-8 hover:border-purple-400 transition-all duration-300 group transform hover:scale-105">
                    <div class="w-16 h-16 bg-purple-500/20 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <img src="{{ asset('img/svg/spark.svg') }}" alt="After Sales" class="w-8 h-8 text-purple-400">
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">After Sales Service</h3>
                    <p class="text-gray-300 leading-relaxed">
                        Kami memberikan layanan after sales untuk semua barang yang dipesan. Jika ada kerusakan dalam masa garansi, hubungi admin kami untuk perbaikan segera.
                    </p>
                </div>

                <!-- Service Card 3 -->
                <div class="bg-gradient-to-br from-green-500/10 to-cyan-500/10 border border-green-500/50 backdrop-blur-lg rounded-2xl p-8 hover:border-green-400 transition-all duration-300 group transform hover:scale-105">
                    <div class="w-16 h-16 bg-green-500/20 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <img src="{{ asset('img/svg/cubes.svg') }}" alt="Pilihan" class="w-8 h-8 text-green-400">
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Beragam Pilihan</h3>
                    <p class="text-gray-300 leading-relaxed">
                        Tersedia berbagai jenis kebutuhan interior seperti Gorden, Blind, Kitchen Set, Backdrop, Wall Panel dan lebih. Kami menyediakan produk untuk semua segmen harga.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section id="faq" class="relative py-20 px-4">
        <div class="relative container mx-auto max-w-3xl">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-white mb-4">Pertanyaan Umum</h2>
                <p class="text-lg text-gray-300">
                    Temukan jawaban atas pertanyaan yang sering ditanyakan tentang produk dan layanan kami
                </p>
            </div>

            <div x-data="{ activeIndex: 0 }" class="space-y-3">
                <!-- FAQ Item 1 -->
                <div class="bg-slate-800/50 backdrop-blur border border-slate-700/50 rounded-lg overflow-hidden hover:border-cyan-500/30 transition-colors duration-300">
                    <button
                        @click="activeIndex === 0 ? activeIndex = null : activeIndex = 0"
                        class="w-full px-6 py-4 flex items-center justify-between group hover:bg-slate-800/80 transition-colors"
                    >
                        <span class="text-lg font-semibold text-white text-left">Apa saja jenis gorden yang tersedia?</span>
                        <img src="{{ asset('img/svg/chevron-down.svg') }}" alt="Toggle" class="w-5 h-5 text-cyan-400 transform transition-transform duration-300" :class="{ 'rotate-180': activeIndex === 0 }">
                    </button>
                    <div x-show="activeIndex === 0" x-collapse class="px-6 pb-4 text-gray-300 border-t border-slate-700/50">
                        Kami menyediakan berbagai jenis gorden termasuk gorden blackout, sheer, semi-transparan, dan gorden motorized dengan berbagai pilihan warna dan material berkualitas tinggi.
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="bg-slate-800/50 backdrop-blur border border-slate-700/50 rounded-lg overflow-hidden hover:border-cyan-500/30 transition-colors duration-300">
                    <button
                        @click="activeIndex === 1 ? activeIndex = null : activeIndex = 1"
                        class="w-full px-6 py-4 flex items-center justify-between group hover:bg-slate-800/80 transition-colors"
                    >
                        <span class="text-lg font-semibold text-white text-left">Berapa lama proses pemasangan?</span>
                        <img src="{{ asset('img/svg/chevron-down.svg') }}" alt="Toggle" class="w-5 h-5 text-cyan-400 transform transition-transform duration-300" :class="{ 'rotate-180': activeIndex === 1 }">
                    </button>
                    <div x-show="activeIndex === 1" x-collapse class="px-6 pb-4 text-gray-300 border-t border-slate-700/50">
                        Proses pemasangan kami biasanya membutuhkan waktu 1-3 hari tergantung kompleksitas proyek. Tim profesional kami akan bekerja dengan cepat namun teliti untuk memastikan hasil terbaik.
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="bg-slate-800/50 backdrop-blur border border-slate-700/50 rounded-lg overflow-hidden hover:border-cyan-500/30 transition-colors duration-300">
                    <button
                        @click="activeIndex === 2 ? activeIndex = null : activeIndex = 2"
                        class="w-full px-6 py-4 flex items-center justify-between group hover:bg-slate-800/80 transition-colors"
                    >
                        <span class="text-lg font-semibold text-white text-left">Apakah ada garansi untuk produk?</span>
                        <img src="{{ asset('img/svg/chevron-down.svg') }}" alt="Toggle" class="w-5 h-5 text-cyan-400 transform transition-transform duration-300" :class="{ 'rotate-180': activeIndex === 2 }">
                    </button>
                    <div x-show="activeIndex === 2" x-collapse class="px-6 pb-4 text-gray-300 border-t border-slate-700/50">
                        Ya, semua produk kami dilengkapi dengan garansi 1 tahun dari pabrik, dan layanan pemasangan kami juga dijamin seumur hidup. Tim after-sales kami siap membantu kapan pun diperlukan.
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="bg-slate-800/50 backdrop-blur border border-slate-700/50 rounded-lg overflow-hidden hover:border-cyan-500/30 transition-colors duration-300">
                    <button
                        @click="activeIndex === 3 ? activeIndex = null : activeIndex = 3"
                        class="w-full px-6 py-4 flex items-center justify-between group hover:bg-slate-800/80 transition-colors"
                    >
                        <span class="text-lg font-semibold text-white text-left">Bagaimana cara melakukan konsultasi desain?</span>
                        <img src="{{ asset('img/svg/chevron-down.svg') }}" alt="Toggle" class="w-5 h-5 text-cyan-400 transform transition-transform duration-300" :class="{ 'rotate-180': activeIndex === 3 }">
                    </button>
                    <div x-show="activeIndex === 3" x-collapse class="px-6 pb-4 text-gray-300 border-t border-slate-700/50">
                        Anda dapat menghubungi kami melalui telepon, email, atau mengunjungi toko fisik kami untuk konsultasi gratis dengan desainer berpengalaman. Kami juga menyediakan layanan virtual consultation.
                    </div>
                </div>

                <!-- FAQ Item 5 -->
                <div class="bg-slate-800/50 backdrop-blur border border-slate-700/50 rounded-lg overflow-hidden hover:border-cyan-500/30 transition-colors duration-300">
                    <button
                        @click="activeIndex === 4 ? activeIndex = null : activeIndex = 4"
                        class="w-full px-6 py-4 flex items-center justify-between group hover:bg-slate-800/80 transition-colors"
                    >
                        <span class="text-lg font-semibold text-white text-left">Apakah tersedia layanan pembayaran cicilan?</span>
                        <img src="{{ asset('img/svg/chevron-down.svg') }}" alt="Toggle" class="w-5 h-5 text-cyan-400 transform transition-transform duration-300" :class="{ 'rotate-180': activeIndex === 4 }">
                    </button>
                    <div x-show="activeIndex === 4" x-collapse class="px-6 pb-4 text-gray-300 border-t border-slate-700/50">
                        Kami menyediakan berbagai opsi pembayaran termasuk cicilan tanpa bunga dengan bank-bank terpercaya. Hubungi tim sales kami untuk informasi lebih lanjut mengenai skema cicilan yang tersedia.
                    </div>
                </div>
            </div>

            <div class="mt-16 text-center">
                <p class="text-gray-400 mb-6">Masih memiliki pertanyaan lain?</p>
                <a href="https://wa.me/1234567890" class="inline-flex items-center gap-2 px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition-colors duration-300">
                    Hubungi Kami via WhatsApp
                </a>
            </div>
        </div>
    </section>
</x-layout>