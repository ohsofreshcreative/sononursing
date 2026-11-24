{{-- charsi:block slug=intimate version=1 schema=1 sha=73b60f894ea7318b --}}

@if ($block->preview)
	@include('blocks.preview-intimate')
@else
<section
	@if (!empty($section_id)) id="{{ $section_id }}" @endif
	@class([
		'b-intimate relative -smt',
		$sectionClass => filled($sectionClass),
		$section_class => filled($section_class),
	])>

	<div class="__wrapper c-main">
		<div class="__content flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
			<div class="__inside lg:w-2/3">
				@if (!empty($g_intimate['subtitle']))
					<p class="__subtitle m-title">{{ $g_intimate['subtitle'] }}</p>
				@endif
				@if (!empty($g_intimate['header']))
					<h2 class="m-header text-h4">{{ $g_intimate['header'] }}</h2>
				@endif
				@if (!empty($r_intimate))
				<div class="__items grid grid-cols-1 gap-6 md:grid-cols-2 md:gap-8">
					@foreach ($r_intimate as $item)
					<div class="__item border-l pl-4">{!! $item['text'] ?? '' !!}</div>
					@endforeach
				</div>
				@endif
			</div>
			@if (!empty($g_intimate['button']['url']))
				<x-button :href="$g_intimate['button']['url']" :target="$g_intimate['button']['target'] ?: null" variant="white" class="shrink-0">{{ $g_intimate['button']['title'] ?: $g_intimate['button']['url'] }}</x-button>
			@endif
		</div>

		@if (!empty($g_intimate['image']['ID']))
			{!! wp_get_attachment_image($g_intimate['image']['ID'], 'full', false, ['class' => '__img mt-12 aspect-video w-full object-cover lg:aspect-2/1']) !!}
		@endif
	</div>

</section>
@endif
