<x-layout>
	<section class="bg-gray-900 text-white min-h-screen pt-20">
		<div class="container mx-auto px-4 py-8">
			<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
				<div>
					<h1 class="text-3xl font-bold">Daftar Produk</h1>
					<p class="text-gray-400 mt-1">Toko Interior — kualitas terbaik untuk rumah Anda</p>
				</div>

                
			</div>
			<div data-query='{{ request('q','') }}' data-category='{{ request('category','') }}' data-placeholder='{{ asset('img/placeholder.png') }}' x-data="productState" x-init="init($el)">
				<div class="flex items-center gap-3 w-full md:w-auto mb-6">
					<label for="searchInput" class="sr-only">Search products</label>
					<input id="searchInput" x-model.debounce.300="query" type="search" placeholder="Search products..." class="w-full md:w-64 px-3 py-2 rounded bg-gray-800 border border-gray-700 text-gray-100 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition" />

					<select x-model="category" class="px-3 py-2 rounded bg-gray-800 border border-gray-700 text-gray-100 focus:outline-none">
						<option value="">All Categories</option>
						@foreach($categories as $cat)
							<option value="{{ $cat }}">{{ str_replace('-', ' ', $cat) }}</option>
						@endforeach
					</select>
				</div>

				<div class="mb-2 text-sm text-gray-400" x-text="'filtered: '+ (itemsCount || 0)"></div>

				<div id="productGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6" aria-live="polite">
					@foreach($products as $p)
						<x-product-card :product="$p" />
					@endforeach
				</div>

				<div id="productPagination" class="mt-8">
					{{ $products->links() }}
				</div>
</x-layout>