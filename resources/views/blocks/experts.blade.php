{{-- charsi:block slug=experts version=1 schema=1 sha=0f3f83159de6dc1b --}}

@if ($block->preview)
	@include('blocks.preview-experts')
@else
<section
	@if (!empty($section_id)) id="{{ $section_id }}" @endif
	@class([
		'b-experts relative -smt',
		$sectionClass => filled($sectionClass),
		$section_class => filled($section_class),
	])>

	<div class="__wrapper c-main grid grid-cols-1 items-center gap-10 lg:grid-cols-2 lg:gap-26">
		<div class="__media">
			@if (!empty($g_experts['image']['ID']))
				{!! wp_get_attachment_image($g_experts['image']['ID'], 'large', false, ['class' => '__img aspect-4/3 w-full object-cover']) !!}
			@endif
		</div>
		<div class="__content max-w-xl">
			@if (!empty($g_experts['header']))
				<h2 class="m-header text-h3 text-primary">{{ $g_experts['header'] }}</h2>
			@endif
			@if (!empty($g_experts['text']))
				<div class="__text wysiwyg">{!! $g_experts['text'] !!}</div>
			@endif
			@if (!empty($g_experts['shortcode']))
				<div class="__form m-btn">{!! do_shortcode($g_experts['shortcode']) !!}</div>
			@endif
		</div>
	</div>

</section>
@endif
