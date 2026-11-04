<x-narsil::ui.backdrop.backdrop-root
	{{ $attributes->twMerge('bg-black/50')->merge([
	    'data-slot' => 'dialog-backdrop',
	]) }}
	x-cloak
	x-on:click.self="$dispatch('dialog-close')"
	x-show="dialogOpen"
	x-transition:enter="animate-in fade-in-0 duration-200"
	x-transition:leave="animate-out fade-out-0 duration-300 fill-mode-forwards"
>
	{{ $slot }}
</x-narsil::ui.backdrop.backdrop-root>
