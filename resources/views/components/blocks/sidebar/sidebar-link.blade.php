<a
	{{ $attributes->twMerge(
	        'flex h-8 w-full items-center gap-2 overflow-hidden rounded-md px-2  outline-hidden transition-colors hover:bg-accent hover:text-accent-foreground data-[active=true]:bg-accent data-[active=true]:font-medium data-[active=true]:text-accent-foreground',
	    )->merge([
	        'data-slot' => 'sidebar-link',
	        'data-active' => $active ? 'true' : 'false',
	        'href' => $url,
	    ]) }}
	@if (($item['target'] ?? null) !== '_blank') wire:navigate @endif
	@if (($item['target'] ?? null) === '_blank') target="_blank" @endif
>
	@if (filled($item['icon'] ?? null))
		<x-narsil::ui.icon.icon-root
			:name="$item['icon']"
			class="text-primary shrink-0"
		/>
	@endif
	<span
		class="truncate opacity-100 transition-opacity duration-300 ease-linear group-data-[state=collapsed]:-z-10 group-data-[state=collapsed]:opacity-0"
	>
		{{ $item['label'] }}
	</span>
	@if (($item['target'] ?? null) === '_blank')
		<x-narsil::ui.icon.icon-root
			class="ml-auto size-4 opacity-0 transition-opacity group-hover/menu-item:opacity-100"
			name="fa-solid-arrow-up-right-from-square"
		/>
	@endif
</a>
