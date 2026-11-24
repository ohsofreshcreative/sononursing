{{-- charsi:block slug=intimate version=1 schema=1 sha=3ae0b7599ce28cb1 --}}

<div class="acf-preview" @if (!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Treść z akapitami i zdjęciem</div>
			<span class="acf-preview__slug">acf/intimate</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@if (!empty($g_intimate['subtitle']))
		<p>{{ $g_intimate['subtitle'] }}</p>
		@endif
		@if (!empty($g_intimate['header']))
		<p class="text-h5">{{ $g_intimate['header'] }}</p>
		@endif
		@if (!empty($g_intimate['button']['title']))
		<div class="acf-preview-actions"><span class="acf-preview-button">{{ $g_intimate['button']['title'] }}</span></div>
		@endif
		@if (!empty($g_intimate['image']['ID']))
		<figure class="acf-preview__media m-0">
			{!! wp_get_attachment_image($g_intimate['image']['ID'], 'thumbnail', false, ['class' => 'h-20 w-32 object-cover']) !!}
		</figure>
		@endif
		<div class="acf-preview__grid grid grid-cols-1 sm:grid-cols-2">
			@foreach (array_slice((array) ($r_intimate ?? []), 0, 6) as $item)
			<div class="acf-preview__card flex flex-col gap-2">
			</div>
			@endforeach
		</div>
	</div>
</div>
