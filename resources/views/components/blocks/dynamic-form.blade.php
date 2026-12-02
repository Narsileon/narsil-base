@php

	#region USE

	use Illuminate\Support\Str;

	#endregion

@endphp

<div
	{{ $attributes->twMerge('grid gap-4') }}
>
	@foreach ($form['steps'] ?? [] as $step)
		@foreach ($step['elements'] ?? [] as $element)
			@php
				$input = $element['input'] ?? [];
				$type = $input['type'] ?? 'text';
				$id = $element['id'];
				$labelFor = $type === 'select' || $type === 'combobox' ? null : $id;
			@endphp
			<div
				class="grid gap-2"
			>
				<label
					@if ($labelFor) for="{{ $labelFor }}" @endif
					class="font-medium"
				>
					{{ Str::ucfirst(trans('narsil::validation.attributes.' . $id)) }}
				</label>
				@if ($type === 'select')
					<x-narsil::blocks.input.input-select
						:id="$id"
						:input="$input"
						:model="$modelName($id)"
						:value="$values[$id] ?? ($input['defaultValue'] ?? '')"
					/>
				@else
					@switch($type)
						@case('range')
							<div
								class="flex items-center gap-3"
							>
								<input
									class="accent-primary w-full"
									id="{{ $id }}"
									max="{{ $input['max'] }}"
									min="{{ $input['min'] }}"
									step="{{ $input['step'] }}"
									type="range"
									wire:model.live="{{ $modelName($id) }}"
									x-on:input="$dispatch('dynamic-form-input', { id: '{{ $id }}', value: $event.target.value })"
								>
								<output
									class="text-muted-foreground w-12 text-right"
								>
									{{ number_format($values[$id] ?? ($input['defaultValue'] ?? 0.25), 2) }}
								</output>
							</div>
						@break

						@default
							<input
								class="bg-accent/50 focus-visible:ring-ring h-9 w-full rounded-lg border px-2.5 outline-none focus-visible:ring-2"
								id="{{ $id }}"
								type="text"
								wire:model.live="{{ $modelName($id) }}"
							>
					@endswitch
				@endif
				@error($modelName($id))
					<p
						class="text-destructive"
						role="alert"
					>
						{{ $message }}
					</p>
				@enderror
			</div>
		@endforeach
	@endforeach
</div>
