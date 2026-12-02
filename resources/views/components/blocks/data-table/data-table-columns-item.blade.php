@php

	#region USE

	use Illuminate\Support\Str;

	#endregion

@endphp

<label
	{{ $attributes->twMerge('flex items-center gap-2 px-2 py-1') }}
>
	<input
		@checked($visible[$column['id']] ?? ($column['visibility'] ?? true))
		type="checkbox"
		x-on:change="toggleColumn('{{ $column['id'] }}', $event.target.checked)"
	>
	{{ Str::ucfirst($column['header'] ?? $column['id']) }}
</label>
