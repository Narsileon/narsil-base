@php

	#region USE

	use Illuminate\Support\Js;
	use Illuminate\Support\Str;

	#endregion

@endphp

<div
	{{ $attributes->twMerge('w-full')->merge([
	    'data-slot' => 'checkboxes-root',
	]) }}
	x-data="{
    values: @js($selectedValues),
    optionValues: @js($optionValues),
    allChecked() {
        return this.optionValues.length > 0 && this.optionValues.every((value) => this.values.includes(value));
    },
    someChecked() {
        return this.values.some((value) => this.optionValues.includes(value)) && !this.allChecked();
    },
    toggleAll() {
        const allChecked = this.allChecked();

        this.values = allChecked ?
            this.values.filter((value) => !this.optionValues.includes(value)) : [...new Set([...this.values, ...this.optionValues])];
        this.$dispatch('narsil-checkboxes-change', { value: this.values });
    },
    toggleValue(value) {
        this.values = this.values.includes(value) ?
            this.values.filter((selectedValue) => selectedValue !== value) : [...this.values, value];
        this.$dispatch('narsil-checkboxes-change', { value: this.values });
    }
}"
>
	<x-narsil::ui.table.table-wrapper>
		<x-narsil::ui.table.table-root>
			<x-narsil::ui.table.table-body>
				<x-narsil::ui.table.table-row
					class="bg-accent border-b-2"
				>
					<x-narsil::ui.table.table-cell>
						<div
							class="flex items-center justify-start gap-2"
						>
							<x-narsil::ui.checkbox.checkbox-root
								:disabled="$disabled"
								aria-label="{{ trans('narsil::ui.all') }}"
								x-bind:data-indeterminate="someChecked() ? 'true' : null"
								x-effect="checked = allChecked()"
								x-on:click="checked = !checked; toggleAll()"
							>
								<x-narsil::ui.checkbox.checkbox-indicator
									x-show="checked && !someChecked()"
								/>
								<span
									class="grid place-content-center text-current"
									x-cloak
									x-show="someChecked()"
								>
									<x-narsil::ui.icon.icon-root
										class="size-3.5 text-current"
										name="fa-solid-minus"
									/>
								</span>
							</x-narsil::ui.checkbox.checkbox-root>
							<span>
								{{ trans('narsil::ui.all') }}
							</span>
						</div>
					</x-narsil::ui.table.table-cell>
				</x-narsil::ui.table.table-row>
				@foreach ($options as $option)
					<x-narsil::ui.table.table-row>
						<x-narsil::ui.table.table-cell>
							<div
								class="flex items-center justify-start gap-2"
							>
								<x-narsil::blocks.checkbox.checkbox-root
									:checked="in_array((string) $option['value'], $selectedValues, true)"
									:disabled="$disabled"
									:id="$id . '-' . $loop->index"
									:name="$name . '[]'"
									:value="$option['value']"
									aria-label="{{ Str::of($option['label'])->stripTags()->toString() }}"
									x-effect="checked = values.includes({{ Js::from((string) $option['value']) }})"
									x-on:click="checked = !checked; toggleValue({{ Js::from((string) $option['value']) }})"
								/>
								<span>
									{{ Str::of($option['label'])->stripTags()->toString() }}
								</span>
							</div>
						</x-narsil::ui.table.table-cell>
					</x-narsil::ui.table.table-row>
				@endforeach
			</x-narsil::ui.table.table-body>
		</x-narsil::ui.table.table-root>
	</x-narsil::ui.table.table-wrapper>
</div>
