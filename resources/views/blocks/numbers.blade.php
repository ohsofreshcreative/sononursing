@if (!empty($block->preview))
@include('blocks.previews.preview-numbers')
@else

@php
$itemCount = count($r_numbers ?? []);
$gridClass = 'grid-cols-1'; // Default for mobile

if ($itemCount > 1) {
$gridClass .= ' md:grid-cols-' . min($itemCount, 5); // Handles 2, 3, 4, 5 items
}
@endphp

<!--- numbers -->

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-numbers relative -smt' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>

	<div class="__wrapper c-main">
		@if (!empty($header))
		<h2 data-gsap-element="header" class="">{{ $header }}</h2>
		@endif
		@if (!empty($r_numbers))
		<div class="__cards grid {{ $gridClass }} gap-8 @if (!empty($header)) mt-14 @endif">
			@foreach ($r_numbers as $item)
			<div data-gsap-element="card" class="__card relative flex flex-col items-center gap-4 px-10 text-center text-white">
				@if (!empty($item['icon']['ID']))
				{!! wp_get_attachment_image($item['icon']['ID'], 'thumbnail', false, ['class' => '__icon h-8 w-auto', 'alt' => '']) !!}
				@endif
				<div class="__txts flex flex-col gap-1">
					@if (!empty($item['title']))
					<p class="text-h5">{{ $item['title'] }}</p>
					@endif
					@if (!empty($item['txt']))
					<p>{!! wp_kses_post($item['txt']) !!}</p>
					@endif
				</div>
			</div>
			@endforeach
		</div>
		@endif
	</div>

</section>

@endif
