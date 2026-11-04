<div
	{{ $attributes->twMerge(
	        'group/combobox-popup relative max-h-72 min-w-48 overflow-hidden border rounded-lg bg-popover text-popover-foreground shadow-md',
	    )->merge([
	        'data-slot' => 'combobox-popup',
	    ]) }}
	x-cloak
	x-on:click.outside="if ($store.narsilDropdown) $store.narsilDropdown.close(dropdownId); comboboxOpen = false"
	x-show="comboboxOpen"
	x-transition.origin.top
>
	{{ $slot }}
</div>
