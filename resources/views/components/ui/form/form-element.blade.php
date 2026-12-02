@php

	#region USE

	use Illuminate\Support\Str;

	#endregion

@endphp

<x-narsil::ui.form.form-field
	:element="$element"
	:id="$id"
	:model="$model"
	:name="$name"
	:orientation="$orientation"
	:translatable="$translatable"
	:translation-values="$translationValues"
	{{ $attributes->twMerge() }}
>
	@if ($translatable)
		@foreach ($translationValues as $language => $translationValue)
			<input
				name="{{ $name }}[{{ $language }}]"
				type="hidden"
				value="{{ $translationValue }}"
				x-bind:value="translationValues['{{ $language }}']"
			>
		@endforeach
	@endif
	@if (!$bare)
		<div
			class="flex items-center justify-between gap-3"
		>
			<div
				class="flex items-center gap-1"
			>
				<x-narsil::ui.field.field-label
					:for="$labelFor"
					:required="$element->required ?? false"
				>
					{{ $element->label }}
				</x-narsil::ui.field.field-label>
				@if ($translatable)
					<x-narsil::ui.icon.icon-root
						class="size-4"
						name="fa-solid-globe"
					/>
					<span
						class="ml-1"
					>
						-
					</span>
					<x-narsil::ui.form.form-field-language
						:id="$id . '-language'"
						:languages="$languages"
						:value="app()->getLocale()"
					/>
				@endif
			</div>
		</div>
	@endif
	@if ($fieldComponent)
		<x-dynamic-component
			:component="$fieldComponent"
			:element="$element"
			:id="$id"
			:input="$input"
			:languages="$languages"
			:name="$name"
			:options="$options"
			:value="$value"
		/>
	@else
		@switch($type)
			@case('array')
				<x-narsil::blocks.input.input-array
					:element="$element"
					:id="$id"
					:input="$input"
					:languages="$languages"
					:value="$value"
				/>
			@break

			@case('asset')
				<x-narsil::blocks.input.input-asset
					:element="$element"
					:id="$id"
					:input="$input"
					:languages="$languages"
					:name="$name"
					:options="$options"
					:translation-values="$translationValues"
					:value="$value"
				/>
			@break

			@case('checkbox')
				<x-narsil::blocks.input.input-checkbox
					:element="$element"
					:id="$id"
					:input="$input"
					:name="$name"
					:value="$value"
				/>
			@break

			@case('combobox')
				<x-narsil::blocks.combobox.combobox-root
					:id="$id"
					:name="$name"
					:options="$input->options ?? []"
					:placeholder="$input->placeholder ?? null"
					:required="$element->required ?? false"
					:value="$value"
				/>
			@break

			@case('file')
				<x-narsil::blocks.input.input-file
					:element="$element"
					:id="$id"
					:input="$input"
					:name="$name"
				/>
			@break

			@case('icon')
				<x-narsil::blocks.input.input-icon
					:element="$element"
					:id="$id"
					:input="$input"
					:name="$name"
					:value="$value"
				/>
			@break

			@case('link')
				<x-narsil::blocks.combobox.combobox-root
					:fetch-route="$input->fetchRoute ?? null"
					:id="$id"
					:min-search-length="3"
					:name="$name"
					:options="$input->initialOptions ?? []"
					:placeholder="$input->placeholder ?? null"
					:required="$element->required ?? false"
					:value="$value"
				/>
			@break

			@case('password')
				<x-narsil::blocks.input.input-password
					:element="$element"
					:id="$id"
					:input="$input"
					:name="$name"
				/>
			@break

			@case('radio')
				<x-narsil::ui.radio-group.radio-group-root>
					@foreach ($input->options ?? [] as $option)
						<x-narsil::ui.radio-group.radio-group-item
							:checked="(string) $value === (string) $option->value"
							:name="$name"
							:required="$element->required ?? false"
							:value="$option->value"
						>
							{{ Str::of($option->label)->stripTags()->toString() }}
						</x-narsil::ui.radio-group.radio-group-item>
					@endforeach
				</x-narsil::ui.radio-group.radio-group-root>
			@break

			@case('range')
				<x-narsil::blocks.input.input-range
					:id="$id"
					:input="$input"
					:name="$name"
					:value="$value"
				/>
			@break

			@case('relations')
				<x-narsil::blocks.input.input-relations
					:element="$element"
					:id="$id"
					:input="$input"
					:languages="$languages"
					:value="$value"
				/>
			@break

			@case('rich-text')
				<x-narsil::blocks.input.input-rich-text
					:element="$element"
					:id="$id"
					:input="$input"
					:languages="$languages"
					:name="$name"
					:value="$value"
				/>
			@break

			@case('select')
				@if ($translatable)
					<x-narsil::blocks.combobox.combobox-root
						:clear-on-reload="$input->clearOnReload ?? []"
						:disabled="$element->readOnly ?? false"
						:id="$id"
						:multiple="$input->multiple ?? false"
						:name="''"
						:options="$input->options ?? []"
						:placeholder="$input->placeholder ?? null"
						:reload="$input->reload ?? null"
						:render-label="$input->renderLabel ?? false"
						:required="$element->required ?? false"
						:value="$value"
						x-on:combobox-change="translationValues[fieldLanguage] = $event.detail.value"
						x-on:field-language-change.window="value = translationValues[$event.detail.value] ?? ''"
						x-on:form-language-change.window="value = translationValues[$event.detail.value] ?? ''"
					/>
				@else
					<x-narsil::blocks.combobox.combobox-root
						:clear-on-reload="$input->clearOnReload ?? []"
						:disabled="$element->readOnly ?? false"
						:id="$id"
						:multiple="$input->multiple ?? false"
						:name="$name"
						:options="$input->options ?? []"
						:placeholder="$input->placeholder ?? null"
						:reload="$input->reload ?? null"
						:render-label="$input->renderLabel ?? false"
						:required="$element->required ?? false"
						:value="$value"
					/>
				@endif
			@break

			@case('switch')
				<x-narsil::blocks.input.input-switch
					:element="$element"
					:id="$id"
					:name="$name"
					:value="$value"
				/>
			@break

			@case('table')
				<x-narsil::blocks.input.input-table
					:element="$element"
					:id="$id"
					:input="$input"
					:languages="$languages"
					:value="$value"
				/>
			@break

			@case('textarea')
				@if ($translatable)
					<x-narsil::ui.textarea.textarea-root
						:maxlength="$input->maxLength ?? null"
						:placeholder="$input->placeholder ?? null"
						:readonly="$element->readOnly ?? false"
						:required="$element->required ?? false"
						x-model="translationValues[fieldLanguage]"
					>
						{{ $value }}
					</x-narsil::ui.textarea.textarea-root>
				@else
					<x-narsil::ui.textarea.textarea-root
						:maxlength="$input->maxLength ?? null"
						:placeholder="$input->placeholder ?? null"
						:readonly="$element->readOnly ?? false"
						:required="$element->required ?? false"
						name="{{ $name }}"
					>
						{{ $value }}
					</x-narsil::ui.textarea.textarea-root>
				@endif
			@break

			@case('tree')
				<x-narsil::blocks.input.input-tree
					:id="$id"
					:menu="$input->menu ?? []"
					:menu-label="$input->menuLabel"
					:name="$name"
					:root-exclusive="$input->rootExclusive ?? false"
					:value="$value"
				/>
			@break

			@default
				@if ($translatable)
					<x-narsil::blocks.input.input-text
						:element="$element"
						:id="$id"
						:input="$input"
						:name="$name"
						:translatable="true"
						:type="$type"
						:value="$value"
						x-model="translationValues[fieldLanguage]"
					/>
				@else
					<x-narsil::blocks.input.input-text
						:element="$element"
						:id="$id"
						:input="$input"
						:name="$name"
						:type="$type"
						:value="$value"
					/>
				@endif
		@endswitch
	@endif
</x-narsil::ui.form.form-field>
