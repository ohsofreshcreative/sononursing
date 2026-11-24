<!--- banner --->

@if (!empty($block->preview))
@include('blocks.previews.preview-banner')
@else

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-banner relative -spt overflow-visible' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>

	@if (!empty($g_banner['image']['ID']))
	<div class="__bg absolute inset-x-0 top-0 h-2/3">
		{!! wp_get_attachment_image($g_banner['image']['ID'], 'full', false, ['class' => 'size-full object-cover', 'alt' => '']) !!}
	</div>
	@endif

	<div class="__wrapper c-main relative z-10 -spt">
		<div class="__content flex flex-col gap-6 max-w-3xl">
			<h1 data-gsap-element="header" class="text-h2">
				{{ $g_banner['title'] }}
			</h1>
			@if (!empty($g_banner['text']))
			<div data-gsap-element="text" class="__txt">
				{!! $g_banner['text'] !!}
			</div>
			@endif
		</div>

		@if (!empty($r_banner))
		<div class="__tiles grid grid-cols-1 gap-6 md:grid-cols-3 mt-8">
			@foreach ($r_banner as $tile)
			<div data-gsap-element="card" class="__tile flex flex-col gap-4 p-10 text-white">
				@if (!empty($tile['icon']['ID']))
				{!! wp_get_attachment_image($tile['icon']['ID'], 'full', false, ['class' => 'size-8 object-contain object-left', 'alt' => '']) !!}
				@endif
				@if (!empty($tile['header']))
				<p class="__header text-h6">{{ $tile['header'] }}</p>
				@endif
				@if (!empty($tile['name']))
				<p class="text-h7">{{ $tile['name'] }}</p>
				@endif
				@if (!empty($tile['text']))
				<div class="__txt">{!! $tile['text'] !!}</div>
				@endif
				@if (!empty($tile['phone']))
				<a class="flex items-center gap-3" href="tel:{{ str_replace(' ', '', $tile['phone']) }}">
					<svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2Z"/></svg>
					{{ $tile['phone'] }}
				</a>
				@endif
				@if (!empty($tile['mail']))
				<a class="flex items-center gap-3" href="mailto:{{ $tile['mail'] }}">
					<svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 6-10 7L2 6"/></svg>
					{{ $tile['mail'] }}
				</a>
				@endif
			</div>
			@endforeach
		</div>
		@endif
	</div>
</section>

@endif
