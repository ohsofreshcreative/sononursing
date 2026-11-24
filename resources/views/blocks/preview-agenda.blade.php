{{-- charsi:block slug=agenda version=1 schema=1 sha=bdcbf3f25662b978 --}}

<div class="acf-preview" @if (!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Zagadnienia</div>
			<span class="acf-preview__slug">acf/agenda</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@if (!empty($g_agenda['image']['ID']))
		<figure class="acf-preview__media m-0">
			{!! wp_get_attachment_image($g_agenda['image']['ID'], 'thumbnail', false, ['class' => 'h-20 w-32 object-cover']) !!}
		</figure>
		@endif
		@if (!empty($g_agenda['subtitle']))
		<p>{{ $g_agenda['subtitle'] }}</p>
		@endif
		@if (!empty($g_agenda['header']))
		<p class="text-h5">{{ $g_agenda['header'] }}</p>
		@endif
		@if (!empty($g_agenda['button']['title']))
		<div class="acf-preview-actions"><span class="acf-preview-button">{{ $g_agenda['button']['title'] }}</span></div>
		@endif
		<div class="acf-preview__grid grid grid-cols-1 sm:grid-cols-2">
			@foreach (array_slice((array) ($r_agenda ?? []), 0, 6) as $item)
			<div class="acf-preview__card flex flex-col gap-2">
				@if (!empty($item['text']))
				<p class="text-h6">{{ $item['text'] }}</p>
				@endif
			</div>
			@endforeach
		</div>
	</div>
</div>
