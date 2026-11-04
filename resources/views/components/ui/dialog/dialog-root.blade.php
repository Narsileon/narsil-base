<div
	{{ $attributes->merge([
	    'data-slot' => 'dialog-root',
	]) }}
	x-data="{ dialogOpen: @js((bool) $open) }"
	x-on:dialog-close="dialogOpen = false"
	x-on:dialog-open.stop="dialogOpen = true"
>
	{{ $slot }}
</div>
