<!--- cta -->

@if (!empty($block->preview))
@include('blocks.previews.preview-cta')
@else

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-cta relative overflow-hidden -smt' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>

	@if (!empty($g_octa['image']['ID']))
	<div class="__bg absolute inset-0">
		{!! wp_get_attachment_image($g_octa['image']['ID'], 'full', false, ['class' => 'size-full object-cover', 'alt' => '']) !!}
	</div>
	@endif

	<div class="__wrapper c-main relative z-10 -spt -spb">
		<div @class(['__inside grid grid-cols-1 items-center gap-6', 'md:grid-cols-2' => $form])>
			<div class="__content flex flex-col text-white">
				@if (!empty($g_octa['subheader']))
				<p data-gsap-element="header" class="__subtitle m-title">{{ $g_octa['subheader'] }}</p>
				@endif
				@if (!empty($g_octa['header']))
				<p data-gsap-element="header" class="text-h4 m-header">{{ $g_octa['header'] }}</p>
				@endif
				@if (!empty($g_octa['txt']))
				<div data-gsap-element="txt" class="__txt text-h4">{!! $g_octa['txt'] !!}</div>
				@endif

				<div class="inline-buttons m-btn">
					@if (!empty($g_octa['button1']))
					<x-button
						:href="$g_octa['button1']['url']"
						variant="secondary"
						data-gsap-element="btn">
						{{ $g_octa['button1']['title'] }}
					</x-button>
					@endif

					@if (!empty($g_octa['button2']))
					<x-button
						:href="$g_octa['button2']['url']"
						variant="white"
						data-gsap-element="btn">
						{{ $g_octa['button2']['title'] }}
					</x-button>
					@endif
				</div>
			</div>

			@if ($form)
			<div data-gsap-element="form" class="bg-white radius p-10">
				<h4 class="!text-primary mb-4">{!! $g_octa['title'] !!}</h4>
				{!! do_shortcode($g_octa['shortcode']) !!}
			</div>
			@endif
		</div>
	</div>

</section>

@endif
