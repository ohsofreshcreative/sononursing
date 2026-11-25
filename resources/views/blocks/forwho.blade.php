{{-- charsi:block slug=forwho version=1 schema=1 sha=8a1b73b53bad2d12 --}}

@if ($block->preview)
	@include('blocks.preview-forwho')
@else
<section
	@if (!empty($section_id)) id="{{ $section_id }}" @endif
	@class([
		'b-forwho relative -smt',
		$sectionClass => filled($sectionClass),
		$section_class => filled($section_class),
	])>

	<div class="__wrapper c-main">
		<div class="__top flex flex-col gap-6 md:flex-row md:items-center md:gap-8">
			<div class="__headline md:flex-1">
				@if (!empty($g_forwho['subtitle']))
					<p class="__subtitle m-title">{{ $g_forwho['subtitle'] }}</p>
				@endif
				@if (!empty($g_forwho['header']))
					<h2 class="text-h4">{{ $g_forwho['header'] }}</h2>
				@endif
			</div>
			@if (!empty($g_forwho['text']))
				<div class="__text wysiwyg text-h7 md:flex-1">{!! $g_forwho['text'] !!}</div>
			@endif
		</div>

		@if (!empty($r_forwho))
		<div class="__slider relative mt-10">
			<div class="swiper forwho-swiper !overflow-visible">
				<div class="swiper-wrapper">
					@foreach ($r_forwho as $item)
					<div class="swiper-slide __tile flex h-auto! w-4/5! flex-col gap-6 border p-10 sm:w-1/2! lg:w-1/3!">
						<p class="__number text-h1" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</p>
						<div class="__txts flex flex-col gap-4">
							@if (!empty($item['header']))
								<h3 class="text-h6">{{ $item['header'] }}</h3>
							@endif
							@if (!empty($item['text']))
								<div class="__text wysiwyg">{!! $item['text'] !!}</div>
							@endif
						</div>
					</div>
					@endforeach
				</div>
			</div>

			{{-- Przy maks. 3 kafelkach wszystkie mieszczą się na desktopie — strzałki tylko na mniejszych ekranach --}}
			<div @class(['__arrows pointer-events-none absolute inset-x-0 top-1/2 z-10 flex -translate-y-1/2 justify-between md:-inset-x-7', 'lg:hidden' => count($r_forwho) <= 3])>
				<button type="button" class="__prev pointer-events-auto flex size-14 items-center justify-center rounded-full bg-white" aria-label="Poprzedni kafelek">
					<svg class="size-4 rotate-180" viewBox="0 0 13 12" fill="currentColor" aria-hidden="true"><path d="M12.73 5.31 7.91.28a.92.92 0 0 0-1.3 0 1 1 0 0 0 0 1.37l3.23 3.38H.92a.95.95 0 0 0 0 1.94h8.92l-3.23 3.38a1 1 0 0 0 0 1.37.92.92 0 0 0 1.3 0l4.82-5.03a1 1 0 0 0 0-1.38Z"/></svg>
				</button>
				<button type="button" class="__next pointer-events-auto flex size-14 items-center justify-center rounded-full bg-white" aria-label="Następny kafelek">
					<svg class="size-4" viewBox="0 0 13 12" fill="currentColor" aria-hidden="true"><path d="M12.73 5.31 7.91.28a.92.92 0 0 0-1.3 0 1 1 0 0 0 0 1.37l3.23 3.38H.92a.95.95 0 0 0 0 1.94h8.92l-3.23 3.38a1 1 0 0 0 0 1.37.92.92 0 0 0 1.3 0l4.82-5.03a1 1 0 0 0 0-1.38Z"/></svg>
				</button>
			</div>
		</div>
		@endif
	</div>

</section>
@endif
