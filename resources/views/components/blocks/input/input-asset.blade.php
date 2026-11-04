<div
	data-slot="input-asset"
	x-data="narsilCropper(@js($options), @js($value), @js($translatable), @js(app()->getLocale()), @js($crops), @js(trans('narsil::ui.edit')))"
	x-effect="if (typeof fieldLanguage !== 'undefined') languageChanged(fieldLanguage)"
	x-on:combobox-change="assetChanged($event.detail.value, $event.detail.option)"
	x-on:field-language-change.window="languageChanged($event.detail.value)"
	x-on:form-language-change.window="languageChanged($event.detail.value)"
	x-on:image-crop-apply.window="if ($event.target.id === dialogId) saveCrop($event.detail.crop)"
>
	<x-narsil::ui.dialog.dialog-root>
		<div
			class="flex w-full items-center gap-2"
			x-on:dialog-open="openCropper()"
		>
			<x-narsil::blocks.combobox.combobox-root
				:fetch-route="'narsil.assets.search'"
				:id="$id"
				:display-value="false"
				:min-search-length="3"
				:name="$name"
				:options="$options"
				:required="$required"
				:value="$value"
				{{ $attributes->twMerge() }}
				x-on:combobox-change="if (isTranslatable) translationValues[fieldLanguage] = $event.detail.value"
				x-on:field-language-change.window="if (isTranslatable) value = translationValues[$event.detail.value] ?? ''"
				x-on:form-language-change.window="if (isTranslatable) value = translationValues[$event.detail.value] ?? ''"
			/>
			@if ($cropName)
				<x-narsil::ui.dialog.dialog-trigger
					aria-label="{{ trans('narsil::ui.edit') }}"
					class="shrink-0"
					size="icon"
					type="button"
					variant="outline"
					x-bind:disabled="!available"
					x-bind:title="cropTitle"
					x-cloak
					x-show="asset && !inLivewireForm"
				>
					<x-narsil::ui.icon.icon-root
						name="fa-regular-pen-to-square"
					/>
				</x-narsil::ui.dialog.dialog-trigger>
			@endif
		</div>
		@if ($cropName)
			<input
				name="{{ $cropName }}"
				type="hidden"
				x-bind:value="JSON.stringify(crops)"
			>
			<x-narsil::blocks.image-editor.image-editor-root />
		@endif
	</x-narsil::ui.dialog.dialog-root>
</div>
