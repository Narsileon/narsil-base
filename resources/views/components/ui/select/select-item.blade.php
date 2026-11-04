@php
	use Illuminate\Support\Js;
@endphp

<button
	{{ $attributes->twMerge(
	        'relative flex min-h-9 w-full cursor-pointer items-center gap-1.5 rounded-md py-1 pr-8 pl-1.5 text-left outline-hidden select-none hover:bg-accent hover:text-accent-foreground',
	    )->merge([
	        'data-slot' => 'select-item',
	        'role' => 'option',
	        'type' => 'button',
	    ]) }}
	x-bind:aria-selected="String(value) === {{ Js::from((string) $value) }}"
	x-on:click="select({{ Js::from($value) }})"
>
	<x-narsil::ui.select.select-item-text>
		{!! $label !!}
	</x-narsil::ui.select.select-item-text>
	<x-narsil::ui.select.select-item-indicator
		:value="$value"
	/>
</button>
