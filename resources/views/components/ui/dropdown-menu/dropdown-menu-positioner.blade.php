<div
	{{ $attributes->twMerge('isolate z-50 outline-none')->merge([
	    'data-slot' => 'dropdown-menu-positioner',
	]) }}
	@if ($align === 'end') x-anchor.bottom-end.offset.{{ $offset }}="$root.querySelector('[data-slot=dropdown-menu-trigger]')" 
	@else x-anchor.bottom-start.offset.{{ $offset }}="$root.querySelector('[data-slot=dropdown-menu-trigger]')" @endif
>
	{{ $slot }}
</div>
