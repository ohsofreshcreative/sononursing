@props([
'link' => null,
])

@if (!empty($link['url']))
<a href="{{ $link['url'] }}" @if (!empty($link['target'])) target="{{ $link['target'] }}" rel="noopener" @endif {{ $attributes }}>
	{{ $slot }}
</a>
@else
<div {{ $attributes }}>
	{{ $slot }}
</div>
@endif
