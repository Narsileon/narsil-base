<x-narsil::ui.button.button-root
	{{ $attributes->merge(['data-slot' => 'dialog-trigger']) }}
	:size="$size"
	:variant="$variant"
	x-on:click="$dispatch('dialog-open')"
>
	{{ $slot }}
</x-narsil::ui.button.button-root>
