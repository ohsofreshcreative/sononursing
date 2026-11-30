<!-- hero --->

@if (!empty($block->preview))
@include('blocks.previews.preview-hero')
@else

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-hero relative bg-main -spt overflow-visible' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>

	@if (!empty($g_hero['video']))
	<video class="absolute inset-0 w-full h-full object-cover z-0" autoplay loop muted playsinline>
		<source src="{{ $g_hero['video'] }}" type="video/mp4">
	</video>
	
	@elseif(!empty($g_hero['image']))
	<figure data-gsap-element="img" class="absolute inset-0 w-full h-full z-0 m-0">
		<picture class="w-full h-full">
			<img src="{{ $g_hero['image']['url'] }}" alt="{{ $g_hero['image']['alt'] }}" class="w-full h-full object-cover" />
		</picture>
	</figure>
	@endif

	@if (!empty($g_hero['video']) || !empty($g_hero['image']))
	<div class="absolute inset-0 z-1 pointer-events-none" style="background: var(--gradient-overlay);"></div>
	@endif

	<div class=" __wrapper c-main relative z-10">
		<div @class(['__content relative flex flex-col justify-center w-full md:w-10/12 lg:w-8/12 z-20 pt-48', 'pb-62' => empty($r_hero), 'pb-24' => !empty($r_hero)])>
			<h1 data-gsap-element="header" class="text-h2 text-white  m-header">
				{{ $g_hero['title'] }}
			</h1>
			@if (!empty($g_hero['text']))
			<div data-gsap-element="text" class="text-white">
				{!! $g_hero['text'] !!}
			</div>
			@endif

			<div class="inline-buttons m-btn">
				@if (!empty($g_hero['button1']))
				<x-button
					:href="$g_hero['button1']['url']"
					variant="secondary"
					class=""
					data-gsap-element="btn">
					{{ $g_hero['button1']['title'] }}
				</x-button>
				@endif

				@if (!empty($g_hero['button2']))
				<x-button
					:href="$g_hero['button2']['url']"
					variant="white"
					class=""
					data-gsap-element="btn">
					{{ $g_hero['button2']['title'] }}
				</x-button>
				@endif
			</div>
		</div>

		@if (!empty($r_hero))
		<div class="__logos relative z-20 grid grid-cols-1 gap-6 pb-12 md:grid-cols-3">
			@foreach ($r_hero as $item)
			<div data-gsap-element="card" class="__logo flex items-center gap-4 text-white">
				@if (!empty($item['image']['ID']))
				{!! wp_get_attachment_image($item['image']['ID'], 'medium', false, ['class' => 'h-16 w-auto shrink-0 object-contain', 'alt' => $item['image']['alt'] ?? '']) !!}
				@else
				<span class="size-16 shrink-0 border border-dashed border-white/50" aria-hidden="true"></span>
				@endif
				@if (!empty($item['text']))
				<p>{{ $item['text'] }}</p>
				@endif
			</div>
			@endforeach
		</div>
		@endif
	</div>

</section>

@endif
