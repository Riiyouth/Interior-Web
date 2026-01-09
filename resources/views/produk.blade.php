<x-layout>
    <!-- Hero Section -->
    <section class="relative pt-32 pb-16 px-4">
        <div class="relative container mx-auto max-w-6xl">
            <div class="text-center mb-12">
                <h1 class="text-5xl font-bold text-white mb-4">Koleksi Produk Interior</h1>
                <p class="text-xl text-gray-300 mb-6">
                    Temukan berbagai pilihan produk berkualitas premium untuk kebutuhan interior rumah dan kantor Anda
                </p>
                <div class="flex flex-wrap justify-center gap-3 text-sm">
                    <div
                        class="inline-flex items-center gap-2 px-4 py-2 bg-cyan-500/10 border border-cyan-500/50 rounded-full text-cyan-300">
                        <img src="{{ asset('img/svg/check.svg') }}" alt="Kualitas Premium" class="w-4 h-4">
                        Kualitas Premium
                    </div>
                    <div
                        class="inline-flex items-center gap-2 px-4 py-2 bg-purple-500/10 border border-purple-500/50 rounded-full text-purple-300">
                        <img src="{{ asset('img/svg/pricing.svg') }}" alt="Harga Terjangkau" class="w-4 h-4">
                        Harga Terjangkau
                    </div>
                    <div
                        class="inline-flex items-center gap-2 px-4 py-2 bg-pink-500/10 border border-pink-500/50 rounded-full text-pink-300">
                        <img src="{{ asset('img/svg/bolt.svg') }}" alt="Layanan Cepat" class="w-4 h-4">
                        Layanan Cepat
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Product Section -->
    <section class="relative mx-10 py-12 px-4 bg-black/40 border border-slate-800 rounded-3xl backdrop-blur-xl"
        data-query='{{ request('q', '') }}' data-category='{{ request('category', '') }}'
        data-placeholder='{{ asset('img/placeholder.png') }}' x-data="productState" x-init="init($el)">
        <div class="container mx-auto max-w-6xl">
            <div class="mb-8">
                <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-4">Cari & Filter</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Search Input -->
                    <div class="md:col-span-2">
                        <label for="searchInput" class="sr-only">Cari produk</label>
                        <div class="relative">
                            <img src="{{ asset('img/svg/search.svg') }}" alt="Cari" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400">
                            <input id="searchInput" x-model.debounce.300="query" type="search"
                                placeholder="Cari produk..."
                                class="w-full pl-10 pr-4 py-3 text-white placeholder-gray-500 bg-slate-800/50 border border-slate-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-transparent transition-all duration-300" />
                        </div>
                    </div>

                    <!-- Category Filter -->
                    <div>
                        <label for="categorySelect" class="sr-only">Kategori</label>
                        <select id="categorySelect" x-model="category"
                            class="w-full px-4 py-3 text-white bg-slate-800/50 border border-slate-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-transparent transition-all duration-300 appearance-none cursor-pointer"
                            style="background-image: url(&quot;data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e&quot;); background-position: right 0.5rem center; background-repeat: no-repeat; background-size: 1.5em 1.5em; padding-right: 2.5rem;">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}">{{ str_replace('-', ' ', $cat) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Results Info -->
            <div class="flex items-center justify-between mb-8">
                <div class="text-sm text-gray-400">
                    Menampilkan <span class="text-cyan-400 font-semibold" x-text="itemsCount || 0"></span> produk
                    <template x-if="category">
                        <span> dalam kategori <span class="text-purple-400 font-semibold" x-text="category"></span></span>
                    </template>
                </div>
            </div>

            <!-- Products Grid -->
            <div id="productGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"
                aria-live="polite">
                @foreach ($products as $p)
                    <x-product-card :product="$p" />
                @endforeach
            </div>

            <!-- No Results State -->
            <div class="hidden" id="noResults">
                <div class="text-center py-16">
                    <div class="w-16 h-16 bg-slate-800/50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <img src="{{ asset('img/svg/search.svg') }}" alt="Tidak ditemukan" class="w-8 h-8 text-gray-400">
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">Produk Tidak Ditemukan</h3>
                    <p class="text-gray-400 mb-6">Coba ubah pencarian atau filter kategori Anda</p>
                    <button onclick="location.href='{{ route('produk') }}'"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-cyan-500 hover:bg-cyan-600 text-white rounded-lg transition-colors duration-300">
                        Lihat Semua Produk
                    </button>
                </div>
            </div>

            <!-- Pagination -->
            <div id="productPagination" class="mt-12">
                {{ $products->links() }}
            </div>
        </div>
    </section>
</x-layout>
