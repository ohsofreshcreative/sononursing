<!--- values --->

@if (!empty($block->preview))
@include('blocks.previews.preview-values')
@else

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-values relative -smt' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	'overflow-hidden __has-bg' => !empty($g_values['bg']['ID']),
	])>

	@if (!empty($g_values['bg']['ID']))
	{!! wp_get_attachment_image($g_values['bg']['ID'], 'full', false, ['class' => '__bg absolute inset-0 size-full object-cover', 'alt' => '']) !!}
	@endif

	<div @class(['__wrapper c-main relative z-20 flex flex-col gap-10', 'lg:flex-row lg:gap-18' => !$wide, 'lg:gap-14' => $wide])>
		<div @class(['__txts', 'lg:w-1/3 lg:shrink-0' => !$wide])>
			@if (!empty($g_values['subtitle']))
			<p class="__subtitle m-title">{{ $g_values['subtitle'] }}</p>
			@endif
			@if (!empty($g_values['header']))
			<h2 data-gsap-element="header" @class(['text-h4 !text-white' => !$wide, 'text-h3' => $wide && empty($g_values['bg']['ID']), 'text-h1 max-w-3xl' => !empty($g_values['bg']['ID'])])>{{ $g_values['header'] }}</h2>
			@endif
			@if (!empty($g_values['text']))
			<div data-gsap-element="txt" @class(['__txt m-btn', 'text-white' => !$wide])>{!! $g_values['text'] !!}</div>
			@endif
		</div>

		@if (!empty($values))
		<div @class(['__cards flex-1 gap-8', 'grid grid-cols-1 sm:grid-cols-2' => !$wide, 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4' => $wide])>
			@foreach ($values as $item)
			<div data-gsap-element="card" @class(['__card flex flex-col gap-6 px-8 py-10', 'border' => !$wide, '__card--fill' => $wide && empty($g_values['bg']['ID'])])>
				@if (!empty($item['icon']['ID']))
				{!! wp_get_attachment_image($item['icon']['ID'], 'thumbnail', false, ['class' => '__icon size-10 object-contain object-left', 'alt' => '']) !!}
				@endif
				<div class="__content flex flex-col gap-4">
					@if (!empty($item['header']))
					<p @class(['__header', 'text-h6' => !$wide, 'text-h7' => $wide])>{{ $item['header'] }}</p>
					@endif
					@if (!empty($item['opis']))
					<div class="__txt">{!! wp_kses_post($item['opis']) !!}</div>
					@endif
				</div>
			</div>
			@endforeach
		</div>
		@endif
	</div>
</section>

@endif
