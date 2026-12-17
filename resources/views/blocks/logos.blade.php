@if (!empty($block->preview))
@include('blocks.previews.preview-logos')
@else

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-logos relative -smt' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>

	<div class="__wrapper flex flex-col gap-8">
		@if(!empty($g_logos['header']))
		<div class="c-main">
			<h2 data-gsap-element="header" class="__header text-h1">{{ $g_logos['header'] }}</h2>
		</div>
		@endif

		@if(!empty($g_logos['r_logos']))
		<div class="__groups c-main flex flex-col gap-16 md:mt-8">
			@foreach($g_logos['r_logos'] as $group)
			<div class="__row flex flex-col gap-8">
				@if(!empty($group['title']))
				<div class="__top flex items-center gap-8 border-b py-6 pr-4">
					<h3 class="__title flex-1 text-h6">{{ $group['title'] }}</h3>
					<span class="text-h7" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
				</div>
				@endif
				@if(!empty($group['logos']))
				<div class="__logos grid grid-cols-2 gap-4 md:grid-cols-4 md:gap-8">
					@foreach($group['logos'] as $logo)
					@continue(empty($logo['image']['ID']))
					<x-logo-link :link="$logo['link']" data-gsap-element="card" class="__logo flex h-38 items-center justify-center bg-white p-6">
						{!! wp_get_attachment_image($logo['image']['ID'], 'medium', false, ['class' => 'size-full object-contain']) !!}
					</x-logo-link>
					@endforeach
				</div>
				@endif
			</div>
			@endforeach
		</div>
		@elseif(!empty($g_logos['logos']))
		<div class="__logos relative w-full overflow-hidden">
			<div class="__track flex w-max items-center gap-6 animate-infinite-scroll">
				@for ($copy = 0; $copy < 4; $copy++)
					@foreach($g_logos['logos'] as $logo)
					@continue(empty($logo['image']['ID']))
					<x-logo-link :link="$logo['link']" :tabindex="$copy > 0 ? '-1' : null" :aria-hidden="$copy > 0 ? 'true' : null" class="__logo radius bg-white flex items-center justify-center px-12 py-6 shrink-0">
						<img
							src="{{ $logo['image']['url'] }}"
							alt="{{ $logo['image']['alt'] ?? '' }}"
							class="w-auto h-10 object-contain" />
					</x-logo-link>
					@endforeach
				@endfor
			</div>
		</div>
		@endif
	</div>
</section>

@endif
