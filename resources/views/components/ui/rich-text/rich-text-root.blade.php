@php
	$content = $html ?? (string) $slot;
@endphp

@if (filled($content))
	<div
		{{ $attributes->twMerge('rich-text prose max-w-none [&_a]:underline [&_a]:underline-offset-3 [&_p:not(:last-child)]:mb-4')->merge([
		        'data-slot' => 'rich-text-root',
		    ]) }}
	>
		{!! $content !!}
	</div>
@endif
