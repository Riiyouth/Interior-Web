@php
	// Load slides from DB (images table). If none, JS will use placeholders.
	$dbSlides = \App\Models\Image::where('is_visible', true)
		->orderBy('position')
		->get()
		->map(function($i){
			return [
				'src' => asset($i->path),
				'title' => $i->title ?? '',
				'subtitle' => $i->subtitle ?? '',
				'cta' => false,
			];
		})->toArray();
@endphp

<div x-data="carousel()" x-init="startAutoplay()" data-slides='@json($dbSlides)' x-cloak class="relative w-full h-[420px] md:h-[520px] overflow-hidden bg-gray-900 rounded-2xl shadow-2xl shadow-black/30">
	<div class="absolute inset-0 bg-gradient-to-br from-gray-900/80 via-gray-900/30 to-gray-900/80"></div>
	<!-- Slides container -->
	<template x-for="(slide, idx) in slides" :key="idx">
		<div
			x-show="idx === current"
			x-transition:enter="transition-opacity duration-500"
			x-transition:enter-start="opacity-0"
			x-transition:enter-end="opacity-100"
			x-transition:leave="transition-opacity duration-400"
			x-transition:leave-start="opacity-100"
			x-transition:leave-end="opacity-0"
			class="absolute inset-0 flex items-center overflow-hidden"
			style="will-change: opacity;">

			<!-- Image element for accessibility and lazy loading -->
			<img :src="slide.src || ''" :alt="slide.title || ''" loading="lazy" class="absolute inset-0 w-full h-full object-cover">

			<!-- Overlay to improve caption contrast -->
			<div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/40 to-black/20"></div>

			<!-- Caption (left but slightly centered) -->
			<div class="relative z-10 max-w-2xl text-left text-white px-6 py-10 md:py-16 md:px-16" :class="`ml-4 md:ml-12 w-[85%] sm:w-3/4 md:w-1/2`">
				<p class="text-xs uppercase tracking-[0.25em] text-cyan-200/80 mb-3">Interior crafted for you</p>
				<h3 class="text-2xl md:text-4xl font-bold leading-tight drop-shadow" x-text="slide.title"></h3>
				<p class="mt-3 text-sm md:text-lg text-white/85" x-text="slide.subtitle"></p>
				<div class="mt-6 flex items-center gap-3">
					<a x-show="slide.cta" :href="slide.ctaHref || '#'" class="relative inline-flex items-center justify-center p-0.5 overflow-hidden text-sm font-medium rounded-lg group bg-gradient-to-br from-cyan-500 to-purple-500 group-hover:from-cyan-500 group-hover:to-purple-500 hover:text-white focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800">
						<span class="relative px-5 py-2.5 transition-all ease-in duration-75 bg-slate-900 rounded-lg group-hover:bg-transparent leading-5 flex items-center gap-2 font-semibold text-white">Learn more</span>
					</a>
					<button @click="next()" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-white/10 border border-white/10 text-white hover:bg-white/15 transition">
						Next
						<img src="{{ asset('img/svg/chevron.svg') }}" alt="Next" class="w-4 h-4 -rotate-90">
					</button>
				</div>
			</div>
		</div>
	</template>

	<!-- Left/Right controls (hidden on sm/md) -->
	<button @click="prev()" class="hidden lg:inline-flex absolute left-4 top-1/2 -translate-y-1/2 z-20 p-3 bg-white/10 text-white rounded-full border border-white/10 hover:bg-white/20 hover:border-cyan-400/60 cursor-pointer backdrop-blur">
		<img src="{{ asset('img/svg/chevron.svg') }}" alt="Previous" class="w-5 h-5 rotate-90">
	</button>
	<button @click="next()" class="hidden lg:inline-flex absolute right-4 top-1/2 -translate-y-1/2 z-20 p-3 bg-white/10 text-white rounded-full border border-white/10 hover:bg-white/20 hover:border-cyan-400/60 cursor-pointer backdrop-blur">
		<img src="{{ asset('img/svg/chevron.svg') }}" alt="Next" class="w-5 h-5 -rotate-90">
	</button>

	<!-- Indicators -->
	<div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-20 flex gap-3 px-4 py-2 rounded-full bg-black/30 backdrop-blur">
		<template x-for="(slide, idx) in slides" :key="idx">
			<button @click="goTo(idx)"
					:class="idx === current ? 'w-6 bg-white shadow' : 'w-3 bg-white/60'"
					class="h-3 rounded-full cursor-pointer transition-all" aria-label="Slide indicator"></button>
		</template>
	</div>
</div>