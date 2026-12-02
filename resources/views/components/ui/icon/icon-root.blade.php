@php

	#region USE

	use Illuminate\Support\Str;

	#endregion

@endphp

@php
	$attributes = $attributes
	    ->except('fill')
	    ->twMerge('size-5 shrink-0 text-primary')
	    ->merge([
	        'aria-hidden' => $title ? 'false' : 'true',
	        'data-slot' => 'icon-root',
	        'role' => $title ? 'img' : 'presentation',
	    ]);
	$svg = Str::replaceMatches(
	    '/<svg\b([^>]*)>/i',
	    static fn(array $matches): string => '<svg ' .
	        Str::trim($matches[1]) .
	        ' ' .
	        $attributes->toHtml() .
	        ' fill="' .
	        $fill .
	        '">',
	    $svg,
	    1,
	);
@endphp

{!! $svg !!}
