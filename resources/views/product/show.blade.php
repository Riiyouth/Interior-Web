<x-layout>
    <section class="bg-gray-900 text-white min-h-screen pt-20">
        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
                <div>
                    <img src="{{ $product->img_url ?? (isset($product['img']) ? asset($product['img']) : asset('img/placeholder.png')) }}" alt="{{ $product->name }}" class="w-full h-96 object-cover rounded-lg shadow-lg">
                </div>
                <div class="pt-4">
                    <h1 class="text-3xl font-bold">{{ $product->name }}</h1>
                    <p class="text-gray-400 mt-2">{{ $product->category ? str_replace('-', ' ', $product->category) : 'Uncategorized' }}</p>
                    <div class="text-emerald-400 font-bold text-2xl mt-4">{{ $product->formatted_price ?? (isset($product['price']) ? ('Rp ' . number_format((float)$product['price'], 0, ',', '.')) : '') }}</div>
                    <div class="prose prose-invert mt-6 text-gray-200">{!! nl2br(e($product->description)) !!}</div>
                    <div class="mt-6">
                        <a href="#" class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded">Add to Cart</a>
                        <a href="{{ route('produk.index') }}" class="inline-block ml-3 text-gray-300">Back to products</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layout>
