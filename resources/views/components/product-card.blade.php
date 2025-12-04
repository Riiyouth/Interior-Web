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

<article class="bg-gray-800 rounded-lg shadow-md overflow-hidden transform transition hover:scale-105">
    <div class="relative w-full h-44 bg-gray-700">
        <img src="{{ $imgUrl }}" alt="{{ $name }}" loading="lazy" class="w-full h-44 object-cover" />
    </div>
    <div class="p-4 text-gray-100 flex flex-col h-40">
        <h3 class="font-semibold text-lg truncate">{{ $name }}</h3>
        <p class="text-sm text-gray-400">{{ $category ? str_replace('-', ' ', $category) : 'Uncategorized' }}</p>
            <div class="mt-2 font-bold text-emerald-400">{{ $formatted }}</div>
        <div class="mt-auto">
                <a href="{{ route('produk.show', $id) }}" class="inline-block w-full text-center bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-2 rounded transition">View</a>
        </div>
    </div>
</article>
