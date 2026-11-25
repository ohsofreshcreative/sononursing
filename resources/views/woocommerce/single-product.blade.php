{{--
Strona wydarzenia (produkt WooCommerce). Nadpisuje woocommerce/single-product.php
przez generoi/sage-woocommerce. Dane: App\View\Composers\Product.
--}}

@extends('layouts.app')

@section('content')
@while(have_posts()) @php(the_post())

<!--- product banner -->
<section data-gsap-anim="section" class="s-product-banner relative overflow-hidden text-white">
	@if (!empty($g_product['image']['ID']))
	<div class="__bg absolute inset-0">
		{!! wp_get_attachment_image($g_product['image']['ID'], 'full', false, ['class' => 'size-full object-cover', 'alt' => '']) !!}
	</div>
	@endif

	<div class="__wrapper c-main relative z-10 -spt -spb flex flex-col gap-12">
		<div class="__headline flex flex-wrap items-center justify-between gap-4">
			<div class="__title">
				<h1 data-gsap-element="header" class="text-h2">
					@if (!empty($g_product['subtitle']))
					{{ $g_product['subtitle'] }}<br>
					@endif
					<span class="text-secondary-accent">{{ $event['title'] ?? get_the_title() }}</span>
				</h1>

				<div class="inline-buttons m-btn">
					@if (!empty($event['open']))
					<x-button :href="$event['cart_url']" variant="secondary" data-gsap-element="btn">Zarejestruj się</x-button>
					@elseif (!empty($event['status']))
					<p class="text-h6">{{ $event['status'] }}</p>
					@endif
					@if (!empty($g_product['program']['url']))
					<x-button :href="$g_product['program']['url']" variant="white" target="_blank" rel="noopener" data-gsap-element="btn">Pobierz program</x-button>
					@endif
				</div>
			</div>

			@if (!empty($g_product['certificates']))
			<div class="__certificates flex items-center gap-6">
				@foreach ($g_product['certificates'] as $image)
				{!! wp_get_attachment_image($image['ID'], 'medium', false, ['class' => 'h-18! w-auto object-contain', 'alt' => $image['alt'] ?? '']) !!}
				@endforeach
			</div>
			@endif
		</div>

		@if (!empty($g_product['place_name']) || !empty($g_product['date']))
		<div class="__tiles grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-8">
			@if (!empty($g_product['place_name']))
			<div data-gsap-element="card" class="__tile flex items-start gap-6 border border-secondary-accent bg-primary-800 p-8">
				<img class="size-12 shrink-0" src="{{ get_template_directory_uri() }}/resources/images/place.svg" alt="" />
				<div class="flex flex-col gap-4">
					<p class="__label text-secondary-accent">Miejsce</p>
					<p class="text-h6">{{ $g_product['place_name'] }}</p>
					@if (!empty($g_product['place_address']))
					<p class="text-primary-100">{{ $g_product['place_address'] }}</p>
					@endif
				</div>
			</div>
			@endif

			@if (!empty($g_product['date']))
			<div data-gsap-element="card" class="__tile flex items-start gap-6 border border-secondary-accent bg-primary-800 p-8">
				<img class="size-12 shrink-0" src="{{ get_template_directory_uri() }}/resources/images/date.svg" alt="" />
				<div class="flex flex-col gap-4">
					<p class="__label text-secondary-accent">Data</p>
					<p class="text-h6">{{ $g_product['date'] }}</p>
					@if (!empty($g_product['time']))
					<p class="text-primary-100">{{ $g_product['time'] }}</p>
					@endif
				</div>
			</div>
			@endif
		</div>
		@endif
	</div>
</section>

<!--- product partners -->
@if (!empty($g_logos['r_logos']))
<section data-gsap-anim="section" class="s-product-partners relative bg-primary-800 text-white">
	<div class="__wrapper c-main -spt -spb flex flex-col gap-12">
		<h2 data-gsap-element="header" class="text-h4">{{ $g_logos['header'] ?: 'Partnerzy wydarzenia' }}</h2>

		<div class="__groups flex flex-col gap-12">
			@foreach ($g_logos['r_logos'] as $group)
			<div class="__row flex flex-col gap-8">
				@if (!empty($group['title']))
				<div class="__top border-b border-secondary-100 py-6 pr-4 md:w-1/2">
					<h3 class="text-h6 text-secondary-accent">{{ $group['title'] }}</h3>
				</div>
				@endif
				@if (!empty($group['gallery']))
				<div class="__logos grid grid-cols-2 gap-4 md:grid-cols-4 md:gap-8">
					@foreach ($group['gallery'] as $image)
					<div data-gsap-element="card" class="__logo flex h-38 items-center justify-center bg-white p-6">
						{{-- size-full! — WooCommerce nadpisuje img { height: auto } poza warstwą Tailwinda --}}
						{!! wp_get_attachment_image($image['ID'], 'medium', false, ['class' => 'size-full! object-contain']) !!}
					</div>
					@endforeach
				</div>
				@endif
			</div>
			@endforeach
		</div>
	</div>
</section>
@endif

<!--- product description -->
<section data-gsap-anim="section" class="s-product-description relative text-white">
	<div class="__wrapper c-main -spt -spb grid grid-cols-1 items-start gap-14 lg:grid-cols-3">
		<div class="__left flex flex-col gap-8 lg:col-span-2">
			<div class="__txts">
				<h2 data-gsap-element="header" class="text-h5 m-header">O wydarzeniu</h2>
				@if (!empty($event['description']))
				<div data-gsap-element="text" class="__entry">
					{!! $event['description'] !!}
				</div>
				@endif
			</div>

			@if (!empty($g_product['r_includes']))
			<div class="__points flex flex-col gap-4">
				@if (!empty($g_product['includes_header']))
				<p class="__points-header text-secondary-200">{{ $g_product['includes_header'] }}</p>
				@endif
				<ul class="grid grid-cols-1 gap-6 md:grid-cols-2">
					@foreach ($g_product['r_includes'] as $item)
					<li class="flex items-center gap-2 text-white!">
						<span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-secondary-100 text-primary" aria-hidden="true">
							<svg class="size-3.5" viewBox="0 0 14 14" fill="currentColor"><path d="M12.0081 3.46347C11.6832 3.13781 11.1555 3.13802 10.8302 3.46347L5.52871 8.77007L3.17244 6.41163C2.84708 6.08597 2.31968 6.08597 1.99432 6.41163C1.66896 6.73729 1.66896 7.26519 1.99432 7.59085L4.93953 10.5388C5.10211 10.7015 5.31529 10.7831 5.52849 10.7831C5.74169 10.7831 5.95507 10.7017 6.11765 10.5388L12.0081 4.64267C12.3334 4.31724 12.3334 3.78912 12.0081 3.46347Z"/></svg>
						</span>
						{{ $item['text'] }}
					</li>
					@endforeach
				</ul>
			</div>
			@endif
		</div>

		<aside data-gsap-element="card" class="__card flex flex-col gap-8 bg-primary-800 px-8 py-12">
			<p class="text-h6">Dołącz do wydarzenia</p>

			@if (!empty($g_product['place_name']) || !empty($g_product['date']))
			<div class="__info flex flex-col gap-4 border-t border-secondary-accent pt-8">
				@if (!empty($g_product['place_name']))
				<div class="flex items-start gap-4">
					<img class="size-8 shrink-0" src="{{ get_template_directory_uri() }}/resources/images/place.svg" alt="" />
					<div class="flex flex-col gap-2">
						<p class="__strong">{{ $g_product['place_name'] }}</p>
						@if (!empty($g_product['place_address']))
						<p class="__small text-primary-100">{{ $g_product['place_address'] }}</p>
						@endif
					</div>
				</div>
				@endif
				@if (!empty($g_product['date']))
				<div class="flex items-start gap-4">
					<img class="size-8 shrink-0" src="{{ get_template_directory_uri() }}/resources/images/date.svg" alt="" />
					<div class="flex flex-col gap-2">
						<p class="__strong">{{ $g_product['date'] }}</p>
						@if (!empty($g_product['time']))
						<p class="__small text-primary-100">{{ $g_product['time'] }}</p>
						@endif
					</div>
				</div>
				@endif
			</div>
			@endif

			@if (!empty($event['price']))
			<div class="__price flex flex-col gap-2 border-t border-secondary-accent pt-6">
				<p>Cena za osobę</p>
				<p class="text-h5">{!! $event['price'] !!}</p>
			</div>
			@endif

			<div class="__buttons flex flex-col gap-4">
				@if (!empty($event['open']))
				<x-button :href="$event['cart_url']" variant="secondary" class="w-full text-center" data-gsap-element="btn">Zarejestruj się</x-button>
				@elseif (!empty($event['status']))
				<p>{{ $event['status'] }}</p>
				@endif
				@if (!empty($g_product['program']['url']))
				<x-button :href="$g_product['program']['url']" variant="white" class="w-full text-center" target="_blank" rel="noopener" data-gsap-element="btn">Pobierz program</x-button>
				@endif
			</div>
		</aside>
	</div>
</section>

@endwhile
@endsection
