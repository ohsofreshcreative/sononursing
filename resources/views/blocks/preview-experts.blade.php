{{-- charsi:block slug=experts version=1 schema=1 sha=3c4738cf05ebda6f --}}

<div class="acf-preview" @if (!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Newsletter</div>
			<span class="acf-preview__slug">acf/experts</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@if (!empty($g_experts['image']['ID']))
		<figure class="acf-preview__media m-0">
			{!! wp_get_attachment_image($g_experts['image']['ID'], 'thumbnail', false, ['class' => 'h-20 w-32 object-cover']) !!}
		</figure>
		@endif
		@if (!empty($g_experts['header']))
		<p class="text-h5">{{ $g_experts['header'] }}</p>
		@endif
		@if (!empty($g_experts['text']))
		<div>{!! wp_trim_words(wp_strip_all_tags($g_experts['text']), 30) !!}</div>
		@endif
		@if (!empty($g_experts['shortcode']))
		<p>{{ $g_experts['shortcode'] }}</p>
		@endif
	</div>
</div>
