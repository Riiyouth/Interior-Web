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

<div x-data="carousel()" x-init="startAutoplay()" data-slides='@json($dbSlides)' x-cloak class="relative w-full h-80 md:h-[480px] overflow-hidden bg-gray-900">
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
			<div class="absolute inset-0 bg-black/40"></div>

			<!-- Caption (left but slightly centered) -->
			<div class="relative z-10 max-w-2xl text-left text-white px-6 py-8 md:py-12 md:px-12" :class="`ml-4 md:ml-12 w-3/4 md:w-1/2`">
				<h3 class="text-xl md:text-3xl font-bold" x-text="slide.title"></h3>
				<p class="mt-2 text-sm md:text-base text-white/90" x-text="slide.subtitle"></p>
				<div class="mt-4">
					<a x-show="slide.cta" :href="slide.ctaHref || '#'" class="inline-block bg-emerald-500 text-white px-4 py-2 rounded-md text-sm">Learn more</a>
				</div>
			</div>
		</div>
	</template>

	<!-- Left/Right controls -->
	<button @click="prev()" class="absolute left-2 top-1/2 -translate-y-1/2 z-20 p-2 bg-black/30 text-white rounded-full hover:bg-black/50">
		<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
	</button>
	<button @click="next()" class="absolute right-2 top-1/2 -translate-y-1/2 z-20 p-2 bg-black/30 text-white rounded-full hover:bg-black/50">
		<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
	</button>

	<!-- Indicators -->
	<div class="absolute bottom-3 left-1/2 -translate-x-1/2 z-20 flex gap-2">
		<template x-for="(slide, idx) in slides" :key="idx">
			<button @click="goTo(idx)"
					:class="idx === current ? 'bg-white' : 'bg-white/50'"
					class="w-3 h-3 rounded-full" aria-label="Slide indicator"></button>
		</template>
	</div>
</div>