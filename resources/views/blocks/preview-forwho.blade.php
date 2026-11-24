{{-- charsi:block slug=forwho version=1 schema=1 sha=56455bcd96b3a857 --}}

<div class="acf-preview" @if (!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Dla kogo</div>
			<span class="acf-preview__slug">acf/forwho</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@if (!empty($g_forwho['subtitle']))
		<p>{{ $g_forwho['subtitle'] }}</p>
		@endif
		@if (!empty($g_forwho['header']))
		<p class="text-h5">{{ $g_forwho['header'] }}</p>
		@endif
		@if (!empty($g_forwho['text']))
		<div>{!! wp_trim_words(wp_strip_all_tags($g_forwho['text']), 30) !!}</div>
		@endif
		<div class="acf-preview__grid grid grid-cols-1 sm:grid-cols-2">
			@foreach (array_slice((array) ($r_forwho ?? []), 0, 6) as $item)
			<div class="acf-preview__card flex flex-col gap-2">
				@if (!empty($item['header']))
				<p class="text-h6">{{ $item['header'] }}</p>
				@endif
			</div>
			@endforeach
		</div>
	</div>
</div>
