<template
	{{ $attributes->merge([
	    'data-slot' => 'select-portal',
	]) }}
	x-on:select-change
	x-teleport="body"
>
	{{ $slot }}
</template>
