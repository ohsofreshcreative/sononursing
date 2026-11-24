{{-- charsi:block slug=about version=1 schema=1 sha=4cb25eabbd6adc05 --}}

<div class="acf-preview" @if (!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">O projekcie</div>
			<span class="acf-preview__slug">acf/about</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@if (!empty($g_about['subtitle']))
		<p>{{ $g_about['subtitle'] }}</p>
		@endif
		@if (!empty($g_about['header']))
		<p class="text-h5">{{ $g_about['header'] }}</p>
		@endif
		@if (!empty($g_about['text']))
		<div>{!! wp_trim_words(wp_strip_all_tags($g_about['text']), 30) !!}</div>
		@endif
		@if (!empty($g_about['image']['ID']))
		<figure class="acf-preview__media m-0">
			{!! wp_get_attachment_image($g_about['image']['ID'], 'thumbnail', false, ['class' => 'h-20 w-32 object-cover']) !!}
		</figure>
		@endif
		@if (!empty($g_about['image2']['ID']))
		<figure class="acf-preview__media m-0">
			{!! wp_get_attachment_image($g_about['image2']['ID'], 'thumbnail', false, ['class' => 'h-20 w-32 object-cover']) !!}
		</figure>
		@endif
		<div class="acf-preview__grid grid grid-cols-1 sm:grid-cols-2">
			@foreach (array_slice((array) ($r_about ?? []), 0, 6) as $item)
			<div class="acf-preview__card flex flex-col gap-2">
				@if (!empty($item['title']))
				<p class="text-h6">{{ $item['title'] }}</p>
				@endif
				@if (!empty($item['text']))
				<p class="text-h6">{{ $item['text'] }}</p>
				@endif
			</div>
			@endforeach
		</div>
	</div>
</div>
