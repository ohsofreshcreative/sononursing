{{-- charsi:block slug=cases version=1 schema=1 sha=7e55a843c541396c --}}

<div class="acf-preview" @if (!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Terminy</div>
			<span class="acf-preview__slug">acf/cases</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@if (!empty($g_cases['subtitle']))
		<p>{{ $g_cases['subtitle'] }}</p>
		@endif
		@if (!empty($g_cases['header']))
		<p class="text-h5">{{ $g_cases['header'] }}</p>
		@endif
	</div>
</div>
