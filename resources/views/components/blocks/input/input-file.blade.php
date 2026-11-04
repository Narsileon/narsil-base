<div
	data-slot="input-file"
	x-data="narsilFileInput(@js($input->previewUrl ?? ''), @js($input->fileName ?? ''), @js($input->imageEditor ?? false))"
	x-on:image-crop-apply.window="if ($event.target.id === dialogId) saveImage($event.detail.canvas)"
>
	<x-narsil::ui.dialog.dialog-root>
		<x-narsil::ui.input-group.input-group-root
			{{ $attributes->twMerge('focus-within:border-primary focus-within:ring-primary h-fit min-h-9 cursor-pointer') }}
			tabindex="0"
			x-on:click="if (!$event.target.closest('button')) $refs.input.click()"
			x-on:dialog-open="openCropper()"
			x-on:dragover.prevent
			x-on:drop.prevent="dropFile($event.dataTransfer.files)"
			x-on:keydown.enter.self.prevent="$refs.input.click()"
		>
			<x-narsil::ui.file.file-upload
				:icon="$element->icon ?? 'fa-solid-upload'"
			/>
			<div
				class="flex w-full items-center gap-3 p-3"
				x-cloak
				x-show="fileName"
			>
				<template
					x-if="preview"
				>
					<img
						alt=""
						class="size-36 rounded-md object-cover"
						x-bind:src="preview"
					/>
				</template>
				<x-narsil::ui.input-group.input-group-text
					class="min-w-0 grow justify-start"
					x-text="fileName"
				/>
				<x-narsil::blocks.tooltip.tooltip-root
					:tooltip="trans('narsil::ui.edit')"
				>
					<x-narsil::ui.dialog.dialog-trigger
						aria-label="{{ trans('narsil::ui.edit') }}"
						size="icon"
						variant="ghost"
						x-cloak
						x-show="canEdit"
					>
						<x-narsil::ui.icon.icon-root
							name="fa-regular-pen-to-square"
						/>
					</x-narsil::ui.dialog.dialog-trigger>
				</x-narsil::blocks.tooltip.tooltip-root>
				<x-narsil::blocks.tooltip.tooltip-root
					:tooltip="trans('narsil::ui.delete')"
				>
					<x-narsil::ui.button.button-root
						aria-label="{{ trans('narsil::ui.delete') }}"
						size="icon"
						variant="ghost"
						x-on:click.stop="clearFile()"
					>
						<x-narsil::ui.icon.icon-root
							class="size-4"
							name="fa-solid-xmark"
						/>
					</x-narsil::ui.button.button-root>
				</x-narsil::blocks.tooltip.tooltip-root>
			</div>
			<x-narsil::ui.input.input-root
				:accept="$input->accept ?? '*/*'"
				:disabled="$element->readOnly ?? false"
				:id="$id"
				:name="$name"
				:required="$element->required ?? false"
				class="hidden"
				type="file"
				x-on:change="setFile($event.target.files[0])"
				x-ref="input"
			/>
		</x-narsil::ui.input-group.input-group-root>
		@if ($input->imageEditor ?? false)
			<x-narsil::blocks.image-editor.image-editor-root
				:reset="false"
				:transform="true"
			/>
		@endif
	</x-narsil::ui.dialog.dialog-root>
</div>
