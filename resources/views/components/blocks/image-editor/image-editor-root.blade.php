<x-narsil::ui.dialog.dialog-portal
	{{ $attributes }}
	x-on:dialog-close="destroyCropper()"
>
	<div
		data-slot="image-editor-portal"
	>
		<x-narsil::ui.dialog.dialog-backdrop />
		<x-narsil::ui.dialog.dialog-popup
			class="max-w-5xl"
			x-bind:aria-labelledby="dialogId + '-title'"
			x-bind:id="dialogId"
		>
			<x-narsil::ui.dialog.dialog-header
				class="border-b"
			>
				<x-narsil::ui.dialog.dialog-title
					class="min-w-0 truncate"
					x-bind:id="dialogId + '-title'"
					x-text="imageName"
				/>
			</x-narsil::ui.dialog.dialog-header>
			<x-narsil::ui.dialog.dialog-body
				class="min-h-0 gap-0 p-0 text-left md:grid-cols-[minmax(0,1fr)_12rem]"
			>
				<div
					class="min-h-0 min-w-0 overflow-hidden"
					wire:ignore
				>
					<img
						alt=""
						class="block w-full"
						x-ref="image"
					>
				</div>
				<div
					class="flex flex-col gap-4 p-4 md:border-l"
					data-slot="image-editor-options"
				>
					<div
						class="flex flex-col gap-2"
					>
						<x-narsil::ui.field.field-label
							:for="$ratioId"
						>
							{{ trans('narsil::validation.attributes.aspect_ratio') }}
						</x-narsil::ui.field.field-label>
						<x-narsil::blocks.select.select-root
							:id="$ratioId"
							:options="$aspectRatios"
							value="free"
							x-bind:inert="!ready"
							x-init="$watch('aspectRatio', next => value = next)"
							x-on:select-change.stop="setAspectRatio($event.detail.value)"
						/>
					</div>
					@if ($transform)
						<x-narsil::ui.separator.separator-root />
						<x-narsil::ui.button.button-root
							type="button"
							variant="outline"
							x-bind:disabled="!ready"
							x-on:click="rotateCrop()"
						>
							{{ trans('narsil::ui.rotate') }}
						</x-narsil::ui.button.button-root>
						<x-narsil::ui.button.button-root
							type="button"
							variant="outline"
							x-bind:disabled="!ready"
							x-on:click="flipCrop()"
						>
							{{ trans('narsil::ui.flip_horizontal') }}
						</x-narsil::ui.button.button-root>
						<x-narsil::ui.button.button-root
							type="button"
							variant="outline"
							x-bind:disabled="!ready"
							x-on:click="flipVerticalCrop()"
						>
							{{ trans('narsil::ui.flip_vertical') }}
						</x-narsil::ui.button.button-root>
					@endif
					@if ($reset)
						<x-narsil::ui.button.button-root
							type="button"
							variant="outline"
							x-on:click="resetCrop()"
						>
							{{ trans('narsil::ui.reset') }}
						</x-narsil::ui.button.button-root>
					@endif
				</div>
			</x-narsil::ui.dialog.dialog-body>
			<x-narsil::ui.dialog.dialog-footer
				class="h-auto shrink-0 flex-row flex-wrap items-center justify-between border-t sm:justify-between"
			>
				<div
					class="flex gap-2"
				>
					<x-narsil::blocks.tooltip.tooltip-root
						:tooltip="trans('narsil::ui.zoom_in')"
					>
						<x-narsil::ui.button.button-root
							aria-label="{{ trans('narsil::ui.zoom_in') }}"
							size="icon"
							type="button"
							variant="outline"
							x-bind:disabled="!ready"
							x-on:click="zoomCrop(0.1)"
						>
							<x-narsil::ui.icon.icon-root
								name="fa-regular-plus"
							/>
						</x-narsil::ui.button.button-root>
					</x-narsil::blocks.tooltip.tooltip-root>
					<x-narsil::blocks.tooltip.tooltip-root
						:tooltip="trans('narsil::ui.zoom_out')"
					>
						<x-narsil::ui.button.button-root
							aria-label="{{ trans('narsil::ui.zoom_out') }}"
							size="icon"
							type="button"
							variant="outline"
							x-bind:disabled="!ready"
							x-on:click="zoomCrop(-0.1)"
						>
							<x-narsil::ui.icon.icon-root
								name="fa-regular-minus"
							/>
						</x-narsil::ui.button.button-root>
					</x-narsil::blocks.tooltip.tooltip-root>
				</div>
				<div
					class="ml-auto flex flex-wrap justify-end gap-2"
				>
					<x-narsil::ui.dialog.dialog-close
						variant="outline"
					>
						{{ trans('narsil::ui.cancel') }}
					</x-narsil::ui.dialog.dialog-close>
					<x-narsil::ui.dialog.dialog-close
						variant="primary"
						x-bind:disabled="!ready"
						x-on:dialog-close.self="applyCrop()"
					>
						{{ trans('narsil::ui.apply') }}
					</x-narsil::ui.dialog.dialog-close>
				</div>
			</x-narsil::ui.dialog.dialog-footer>
		</x-narsil::ui.dialog.dialog-popup>
	</div>
</x-narsil::ui.dialog.dialog-portal>
