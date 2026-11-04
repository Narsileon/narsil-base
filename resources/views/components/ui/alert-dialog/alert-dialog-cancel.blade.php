<x-narsil::ui.button.button-root
	{{ $attributes->twMerge('ml-auto')->merge([
	    'data-slot' => 'alert-dialog-cancel',
	    'type' => 'button',
	]) }}
	variant="ghost"
	x-on:click="$dispatch('alert-dialog-close')"
>
	{{ $slot }}
</x-narsil::ui.button.button-root>
