<div
	{{ $attributes->twMerge('relative rounded-lg bg-popover text-popover-foreground shadow transition-all duration-300 outline-none origin-(--transform-origin)') }}
	data-slot="navigation-menu-popup"
>
	{{ $slot }}
</div>
