<x-narsil::ui.dropdown-menu.dropdown-menu-submenu-root {{ $attributes->twMerge()->merge(['data-slot' => 'dropdown-submenu']) }}>
	<x-narsil::ui.dropdown-menu.dropdown-menu-submenu-trigger
		aria-haspopup="menu"
		class="h-9 w-full justify-between"
		x-bind:aria-expanded="dropdownSubmenuOpen"
	>
		<span class="inline-flex items-center gap-2">
			@if ($icon)
				<x-narsil::ui.icon.icon-root :name="$icon" />
			@endif
			{{ $label }}
		</span>
		<x-narsil::ui.icon.icon-root name="fa-solid-chevron-right" />
	</x-narsil::ui.dropdown-menu.dropdown-menu-submenu-trigger>
	<x-narsil::ui.dropdown-menu.dropdown-menu-portal x-on:click.stop="">
		<x-narsil::ui.dropdown-menu.dropdown-menu-submenu-positioner>
			<x-narsil::ui.dropdown-menu.dropdown-menu-submenu-popup class="border">
				{{ $slot }}
			</x-narsil::ui.dropdown-menu.dropdown-menu-submenu-popup>
		</x-narsil::ui.dropdown-menu.dropdown-menu-submenu-positioner>
	</x-narsil::ui.dropdown-menu.dropdown-menu-portal>
</x-narsil::ui.dropdown-menu.dropdown-menu-submenu-root>
