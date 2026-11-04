<button
	{{ $attributes->twMerge(
	        'flex h-9 w-full cursor-default items-center justify-between gap-1 rounded-md px-3 py-2 outline-hidden select-none data-open:bg-accent data-open:text-accent-foreground focus:bg-accent focus:text-accent-foreground hover:bg-accent hover:text-accent-foreground' .
	            ($inset ? ' pl-8' : ''),
	    )->merge([
	        'data-slot' => 'dropdown-menu-submenu-trigger',
	        'type' => 'button',
	    ]) }}
	@if ($inset) data-inset="true" @endif
	x-on:click="dropdownSubmenuOpen = true"
	x-on:mouseenter="dropdownSubmenuOpen = true"
>
	{{ $slot }}
</button>
