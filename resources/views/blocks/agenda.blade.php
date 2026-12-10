{{-- charsi:block slug=agenda version=1 schema=1 sha=c2e83f42aa9b14ce --}}

@if ($block->preview)
	@include('blocks.preview-agenda')
@else
<section
	@if (!empty($section_id)) id="{{ $section_id }}" @endif
	@class([
		'b-agenda relative -smt',
		$sectionClass => filled($sectionClass),
		$section_class => filled($section_class),
	])>

	<div class="__wrapper c-main grid grid-cols-1 items-center gap-10 lg:grid-cols-2 lg:gap-20">
		<div class="__media">
			@if (!empty($g_agenda['image']['ID']))
				{!! wp_get_attachment_image($g_agenda['image']['ID'], 'full', false, ['class' => '__img aspect-4/5 w-full object-cover']) !!}
			@endif
		</div>
		<div class="__content">
			@if (!empty($g_agenda['subtitle']))
				<p class="__subtitle m-title">{{ $g_agenda['subtitle'] }}</p>
			@endif
			@if (!empty($g_agenda['header']))
				<h2 class="m-header text-h4">{{ $g_agenda['header'] }}</h2>
			@endif
			@if (!empty($r_agenda))
			<ol class="__items flex flex-col text-white">
				@foreach ($r_agenda as $item)
				<li class="__item flex items-center gap-4 border-b py-4">
					<span class="__number text-h7" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
					<span>{{ $item['text'] ?? '' }}</span>
				</li>
				@endforeach
			</ol>
			@endif
			@if (!empty($g_agenda['button']['url']) || !empty($g_agenda['pdf']['url']))
				<div class="inline-buttons m-btn">
					@if (!empty($g_agenda['button']['url']))
						<x-button :href="$g_agenda['button']['url']" :target="$g_agenda['button']['target'] ?: null" variant="secondary">{{ $g_agenda['button']['title'] ?: $g_agenda['button']['url'] }}</x-button>
					@endif
					@if (!empty($g_agenda['pdf']['url']))
						<x-button :href="$g_agenda['pdf']['url']" target="_blank" rel="noopener" variant="secondary">Sprawdź szczegóły</x-button>
					@endif
				</div>
			@endif
		</div>
	</div>

</section>
@endif
