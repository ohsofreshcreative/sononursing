{{-- charsi:block slug=about version=1 schema=1 sha=831030bf32e9cf5e --}}

@if ($block->preview)
	@include('blocks.preview-about')
@else
<section
	@if (!empty($section_id)) id="{{ $section_id }}" @endif
	@class([
		'b-about relative -smt',
		$sectionClass => filled($sectionClass),
		$section_class => filled($section_class),
	])>

	@php($hasMedia = !empty($g_about['image']['ID']) || !empty($g_about['image2']['ID']))

	<div @class(['__wrapper c-main grid grid-cols-1 items-center gap-10', 'lg:grid-cols-2' => $hasMedia])>
		<div class="__content">
			@if (!empty($g_about['subtitle']))
				<p class="__subtitle m-title">{{ $g_about['subtitle'] }}</p>
			@endif
			@if (!empty($g_about['header']))
				<h2 class="m-header text-h3 text-white">{{ $g_about['header'] }}</h2>
			@endif
			@if (!empty($g_about['text']))
				<div @class(['__text wysiwyg', 'max-w-lg' => $hasMedia, 'gap-10 lg:columns-2' => !$hasMedia])>{!! $g_about['text'] !!}</div>
			@endif

			@if (!empty($r_about))
			<div class="__items m-btn flex flex-wrap gap-10">
				@foreach ($r_about as $item)
				<div class="__item">
					@if (!empty($item['title']))
						<p class="__label">{{ $item['title'] }}</p>
					@endif
					@if (!empty($item['text']))
						<p class="text-h7">{{ $item['text'] }}</p>
					@endif
				</div>
				@endforeach
			</div>
			@endif
		</div>

		@if ($hasMedia)
		<div class="__photos relative grid grid-cols-1">
			@if (!empty($g_about['image']['ID']))
				{!! wp_get_attachment_image($g_about['image']['ID'], 'large', false, ['class' => '__img col-start-1 row-start-1 ml-auto aspect-3/4 w-3/4 object-cover']) !!}
			@endif
			@if (!empty($g_about['image2']['ID']))
				{!! wp_get_attachment_image($g_about['image2']['ID'], 'large', false, ['class' => '__img col-start-1 row-start-1 mt-40 aspect-5/6 w-3/5 lg:mt-66 self-start object-cover']) !!}
			@endif
		</div>
		@endif
	</div>

</section>
@endif
