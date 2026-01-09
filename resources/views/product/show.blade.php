<x-layout>
    <section class="bg-gray-900 text-white min-h-screen mt-20">
        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-start">
                @php
                    // Normalize images: use non-empty array, map to URLs, drop empties/dupes; else fallback
                    if (!empty($product->images) && is_array($product->images)) {
                        $images = array_values(array_unique(array_filter(array_map(function ($img) {
                            if (empty($img)) {
                                return null;
                            }
                            // normalize slashes and trim leading slashes
                            if (!filter_var($img, FILTER_VALIDATE_URL)) {
                                $img = str_replace('\\', '/', $img);
                                $img = ltrim($img, '/');
                                return asset($img);
                            }
                            return $img;
                        }, $product->images))));
                    }

                    if (empty($images)) {
                        $fallback = $product->img_url ?? (isset($product['img']) ? asset($product['img']) : asset('img/placeholder.png'));
                        $images = [$fallback];
                    }
                @endphp

                <div x-data='{ main: @json($images[0]), images: @json($images) }' class="space-y-4">
                    <img :src="main" alt="{{ $product->name }}" class="w-full h-96 object-cover rounded-lg shadow-lg" />

                    <!-- Thumbnails (always show; main image is first) -->
                    <div class="flex items-center space-x-3 mt-2">
                        <template x-for="(img, idx) in images" :key="idx">
                            <button type="button" @click="main = img" :aria-label="'Show image ' + (idx+1)" class="w-20 h-20 rounded overflow-hidden border-2 border-transparent hover:border-emerald-400 focus:outline-none" :class="main === img ? 'border-emerald-400' : ''">
                                <img :src="img" class="w-full h-full object-cover" alt="Thumbnail" />
                            </button>
                        </template>
                    </div>
                </div>
                <div class="pt-4">
                    <h1 class="text-3xl font-bold">
                        {{ $product->name }}
                    </h1>
                    <p class="text-gray-400 mt-2">
                        {{ $product->category ? str_replace('-', ' ', $product->category) : 'Uncategorized' }}
                    </p>
                    <div class="text-emerald-400 font-bold text-2xl mt-4">
                        {{ $product->formatted_price ?? (isset($product['price']) ? ('Rp ' . number_format((float)$product['price'], 0, ',', '.')) : '') }}
                    </div>
                    <div class="prose prose-invert mt-6 text-gray-200">
                        {!! nl2br(e($product->description)) !!}
                    </div>
                    <div class="mt-6">
                        <a href="#" class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2 rounded">Add to Cart</a>
                        <a href="{{ route('produk.index') }}" class="inline-block ml-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold px-4 py-2 rounded">Back to products</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layout>
