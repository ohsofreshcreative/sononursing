{{-- charsi:block slug=team version=1 schema=1 sha=f2083ec9dc8c382e --}}

@if ($block->preview)
	@include('blocks.preview-team')
@else
<section
	@if (!empty($section_id)) id="{{ $section_id }}" @endif
	@class([
		'b-team relative -smt',
		$sectionClass => filled($sectionClass),
		$section_class => filled($section_class),
	])>

	<div class="__wrapper c-main">
		@if (!empty($g_team['header']))
			<h2 class="text-h3">{{ $g_team['header'] }}</h2>
		@endif

		@if (!empty($groups))
		<div class="__groups mt-20 flex flex-col gap-12">
			@foreach ($groups as $group)
			<div class="__row">
				@if (!empty($group['title']))
					<h3 class="__group m-header text-h6">{{ $group['title'] }}</h3>
				@endif
				<div @class([
					'__cards grid grid-cols-1 gap-8 md:grid-cols-2',
					'xl:grid-cols-4' => count($group['items']) === 4,
					'lg:grid-cols-3' => count($group['items']) !== 4,
				])>
					@foreach ($group['items'] as $item)
					<div class="__card flex flex-col px-8 py-10 shadow-lg">
						@if (!empty($item['image']['ID']))
							{!! wp_get_attachment_image($item['image']['ID'], 'large', false, ['class' => '__img m-img mx-auto aspect-square w-56 shrink-0 rounded-full object-cover']) !!}
						@endif
						@if (!empty($item['header']))
							<p class="m-header text-h7">{{ $item['header'] }}</p>
						@endif
						@if (!empty($item['text']))
							<div class="__text wysiwyg">{!! $item['text'] !!}</div>
						@endif
					</div>
					@endforeach
				</div>
			</div>
			@endforeach
		</div>
		@endif
	</div>

</section>
@endif
