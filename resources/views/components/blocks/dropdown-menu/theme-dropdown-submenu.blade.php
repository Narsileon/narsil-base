<div
	{{ $attributes->twMerge()->merge(['data-slot' => 'theme-dropdown-submenu']) }}
	x-data="narsilTheme(@js($theme), theme => $wire.setTheme(theme))"
>
	<x-narsil::blocks.dropdown-menu.dropdown-submenu
		:label="trans('narsil::ui.theme')"
		class="w-full"
		icon="fa-solid-palette"
	>
		<x-narsil::ui.dropdown-menu.dropdown-menu-radio-group
			x-on:mouseleave="if (!themeTransitioning) dropdownSubmenuOpen = false"
		>
			@foreach ([
								'light' => 'fa-regular-sun',
								'dark' => 'fa-regular-moon',
								'system' => 'fa-solid-circle-half-stroke',
				] as $theme => $icon)
				<x-narsil::ui.dropdown-menu.dropdown-menu-radio-item
					class="h-9 w-full pl-3 pr-8"
					data-theme="{{ $theme }}"
					wire:key="theme-option-{{ $theme }}"
					x-bind:aria-checked="theme === $el.dataset.theme"
					x-on:click="selectTheme($el.dataset.theme, $event.currentTarget)"
				>
					<x-narsil::ui.icon.icon-root
						:name="$icon"
						class="text-primary size-5"
					/>
					{{ trans('narsil::themes.' . $theme) }}
					<x-narsil::ui.dropdown-menu.dropdown-menu-radio-item-indicator
						x-show="theme === $el.parentElement.dataset.theme"
					>
						<x-narsil::ui.icon.icon-root
							name="fa-solid-check"
						/>
					</x-narsil::ui.dropdown-menu.dropdown-menu-radio-item-indicator>
				</x-narsil::ui.dropdown-menu.dropdown-menu-radio-item>
			@endforeach
		</x-narsil::ui.dropdown-menu.dropdown-menu-radio-group>
	</x-narsil::blocks.dropdown-menu.dropdown-submenu>
</div>
