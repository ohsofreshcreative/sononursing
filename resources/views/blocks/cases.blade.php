{{-- charsi:block slug=cases version=1 schema=1 sha=44f267152f68944b --}}

@if ($block->preview)
	@include('blocks.preview-cases')
@else
<section
	@if (!empty($section_id)) id="{{ $section_id }}" @endif
	@class([
		'b-cases relative -smt',
		$sectionClass => filled($sectionClass),
		$section_class => filled($section_class),
	])>

	<div class="__wrapper c-main">
		<div class="__top max-w-2xl">
			@if (!empty($g_cases['subtitle']))
				<p class="__subtitle m-title">{{ $g_cases['subtitle'] }}</p>
			@endif
			@if (!empty($g_cases['header']))
				<h2 class="text-h3 text-primary">{{ $g_cases['header'] }}</h2>
			@endif
		</div>

		@if (!empty($products))
		<div class="__table mt-16 flex flex-col">
			@foreach ($products as $product)
			<div class="__row grid grid-cols-1 items-center gap-4 px-8 py-6 md:grid-cols-4">
				<div class="__place flex items-center gap-6">
					<img class="size-12 shrink-0" src="{{ get_template_directory_uri() }}/resources/images/calendar.svg" alt="" />
					<h3 class="text-h7"><a href="{{ $product['url'] }}">{{ $product['title'] }}</a></h3>
				</div>
				<div class="__place-info">
					<p>{{ $product['place_name'] ?: 'Miejsce wkrótce' }}</p>
					@if (!empty($product['place_name']) && !empty($product['place_address']))
						<p>{{ $product['place_address'] }}</p>
					@endif
				</div>
				<div class="md:text-center">
					@if (!empty($product['program']))
						<a class="__program underline" href="{{ $product['program'] }}" target="_blank" rel="noopener">Program wydarzenia</a>
					@endif
				</div>
				<div class="__status md:text-center">
					@if ($product['open'])
						<x-button :href="$product['url']" variant="secondary">Zarejestruj się</x-button>
					@else
						<p>{{ $product['status'] }}</p>
					@endif
				</div>
			</div>
			@endforeach
		</div>
		@endif
	</div>

</section>
@endif
