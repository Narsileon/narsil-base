@php
	$popupClasses = match ($variant) {
		'bottom' => 'inset-x-0 bottom-0 max-h-dvh w-full border-t',
		'left' => 'inset-y-0 left-0 h-dvh w-full max-w-sm border-r',
		'right' => 'inset-y-0 right-0 h-dvh w-full max-w-sm border-l',
		'top' => 'inset-x-0 top-0 max-h-dvh w-full border-b',
		default => 'top-1/2 left-1/2 max-h-[calc(100%-2rem)] w-[calc(100%-2rem)] max-w-lg -translate-x-1/2 -translate-y-1/2 rounded-xl border shadow-lg',
	};
	$enterClasses = match ($variant) {
		'bottom' => 'slide-in-from-bottom',
		'left' => 'slide-in-from-left',
		'right' => 'slide-in-from-right',
		'top' => 'slide-in-from-top',
		default => 'fade-in-0 zoom-in-95',
	};
	$leaveClasses = match ($variant) {
		'bottom' => 'slide-out-to-bottom',
		'left' => 'slide-out-to-left',
		'right' => 'slide-out-to-right',
		'top' => 'slide-out-to-top',
		default => 'fade-out-0 zoom-out-95',
	};
@endphp

<section
	{{ $attributes->twMerge('@container/dialog-popup fixed z-50 flex flex-col overflow-hidden bg-card text-card-foreground ease-in-out ' . $popupClasses)->merge([
		'data-slot' => 'dialog-popup',
		'data-variant' => $variant,
		'role' => 'dialog',
	]) }}
	aria-modal="true"
	x-cloak
	x-on:keydown.escape.window="$dispatch('dialog-close')"
	x-show="dialogOpen"
	x-transition:enter="animate-in duration-200 {{ $enterClasses }}"
	x-transition:leave="animate-out duration-300 fill-mode-forwards {{ $leaveClasses }}"
>
	{{ $slot }}
	@if ($showCloseButton)
		<x-narsil::ui.dialog.dialog-close
			aria-label="{{ trans('narsil::ui.close') }}"
			class="absolute right-3 top-3"
			size="icon-sm"
			variant="ghost"
		>
			<x-narsil::ui.icon.icon-root
				class="size-4!"
				name="fa-solid-xmark"
			/>
			<span
				class="sr-only"
			>
				{{ trans('narsil::ui.close') }}
			</span>
		</x-narsil::ui.dialog.dialog-close>
	@endif
</section>
