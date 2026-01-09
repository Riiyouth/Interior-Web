@props(['product'])

@php
    // Support both Eloquent model and array payloads
    $id = $product->id ?? ($product['id'] ?? '');
    $name = $product->name ?? ($product['name'] ?? '');
    $category = $product->category ?? ($product['category'] ?? '');
    $price = $product->price ?? ($product['price'] ?? '');
    $formatted = $product->formatted_price ?? ($product['formatted_price'] ?? ($price !== '' ? ('Rp ' . number_format((float)$price, 0, ',', '.')) : ''));
    $imgUrl = $product->img_url ?? $product->imgUrl ?? ($product['img'] ?? ($product['imgUrl'] ?? asset('img/placeholder.png')));
@endphp

<article class="group bg-gradient-to-br from-slate-800/50 to-slate-900/50 backdrop-blur border border-slate-700/50 rounded-xl overflow-hidden transform transition-all duration-300 hover:border-cyan-500/50 hover:shadow-xl hover:shadow-cyan-500/20">
    <!-- Image Container -->
    <div class="relative w-full h-52 bg-slate-800/80 overflow-hidden">
        <img src="{{ $imgUrl }}" alt="{{ $name }}" loading="lazy" class="w-full h-52 object-cover group-hover:scale-110 transition-transform duration-500" />
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
        
        <!-- Category Badge -->
        <div class="absolute top-3 left-3">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-cyan-500/20 border border-cyan-500/50 text-cyan-300">
                {{ $category ? str_replace('-', ' ', $category) : 'Produk' }}
            </span>
        </div>
    </div>

    <!-- Content -->
    <div class="p-5 flex flex-col h-40">
        <!-- Title -->
        <h3 class="font-bold text-lg text-white line-clamp-2 group-hover:text-cyan-300 transition-colors duration-300 mb-2">
            {{ $name }}
        </h3>

        <!-- Price -->
        <div class="mt-auto space-y-3">
            <div class="flex items-baseline gap-2">
                <span class="text-2xl font-bold bg-gradient-to-r from-cyan-400 to-purple-400 bg-clip-text text-transparent">
                    {{ $formatted }}
                </span>
            </div>

            <!-- CTA Button -->
            <a href="{{ route('produk.show', $product) }}" class="relative inline-flex w-full items-center justify-center p-0.5 overflow-hidden text-sm font-medium rounded-lg group bg-gradient-to-br from-cyan-500 to-purple-500 group-hover:from-cyan-500 group-hover:to-purple-500 hover:text-white focus:ring-4 focus:outline-none focus:ring-blue-300">
                <span class="relative w-full px-4 py-2.5 transition-all ease-in duration-75 bg-slate-900 rounded-lg group-hover:bg-transparent leading-5 text-white font-semibold flex items-center justify-center gap-2">
                    <span>Lihat Detail</span>
                    <img src="{{ asset('img/svg/arrow-right.svg') }}" alt="Detail" class="w-4 h-4 group-hover:translate-x-1 transition-transform">
                </span>
            </a>
        </div>
    </div>
</article>
