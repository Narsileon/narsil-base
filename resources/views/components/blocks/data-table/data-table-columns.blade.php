@php

	#region USE

	use Illuminate\Support\Str;

	#endregion

@endphp

<x-narsil::ui.popover.popover-root>
	<x-narsil::blocks.tooltip.tooltip-root
		:tooltip="trans('narsil::data-table.columns')"
	>
		<x-narsil::ui.popover.popover-trigger
			:as-child="true"
		>
			<x-narsil::ui.button.button-root
				{{ $attributes->twMerge() }}
				aria-label="{{ trans('narsil::data-table.columns') }}"
				variant="outline"
			>
				<x-narsil::ui.icon.icon-root
					name="fa-solid-columns"
				/>
			</x-narsil::ui.button.button-root>
		</x-narsil::ui.popover.popover-trigger>
	</x-narsil::blocks.tooltip.tooltip-root>
	<x-narsil::ui.popover.popover-portal>
		<x-narsil::ui.popover.popover-positioner
			align="end"
			side-offset="8"
		>
			<x-narsil::ui.popover.popover-popup
				class="w-fit border-none bg-transparent p-0 shadow-none ring-0"
			>
				<x-narsil::ui.card.card-root
					class="w-fit"
				>
					<x-narsil::ui.card.card-header
						class="border-b"
					>
						<x-narsil::ui.card.card-title>
							{{ trans('narsil::data-table.columns') }}
						</x-narsil::ui.card.card-title>
						<x-narsil::ui.card.card-action>
							<x-narsil::ui.popover.popover-close-button
								size="icon-sm"
							/>
						</x-narsil::ui.card.card-action>
					</x-narsil::ui.card.card-header>
					<x-narsil::ui.card.card-content
						class="max-h-96 gap-y-0 overflow-y-auto"
					>
						<x-narsil::ui.sortable.sortable-list>
							@foreach ($columns as $column)
								@if (($column['enableHiding'] ?? true) === false)
									@continue
								@endif
								<div
									class="bg-background flex h-9 items-center gap-2 overflow-hidden rounded-md border pr-1"
									data-sortable-item="{{ $column['id'] }}"
									x-sort:item="@js((string) $column['id'])"
								>
									<x-narsil::ui.sortable.sortable-handle
										aria-label="{{ trans('narsil::ui.move') }} '{{ Str::ucfirst($column['header'] ?? $column['id']) }}'"
									>
									</x-narsil::ui.sortable.sortable-handle>
									<span
										class="grow truncate"
									>
										{{ Str::ucfirst($column['header'] ?? $column['id']) }}
									</span>
									<x-narsil::blocks.switch.switch-root
										:checked="$visible[$column['id']] ?? ($column['visibility'] ?? true)"
										name="column-{{ $column['id'] }}"
										x-on:change="toggleColumn('{{ $column['id'] }}', $event.target.checked)"
									/>
									<x-narsil::blocks.sortable.sortable-item-menu
										:id="$column['id']"
									/>
								</div>
							@endforeach
						</x-narsil::ui.sortable.sortable-list>
					</x-narsil::ui.card.card-content>
					<x-narsil::ui.card.card-footer
						class="border-t"
					>
						<div
							class="flex w-full gap-2"
						>
							@if ($uuid)
								<form
									action="{{ route('narsil.tables.destroy', $uuid) }}"
									class="flex-1/2 min-w-0"
									method="POST"
								>
									@csrf
									@method('DELETE')
									<x-narsil::ui.button.button-root
										class="w-full"
										type="submit"
										variant="secondary"
									>
										{{ trans('narsil::ui.reset') }}
									</x-narsil::ui.button.button-root>
								</form>
							@endif
							<x-narsil::ui.button.button-root
								class="flex-1/2 min-w-0"
								type="button"
								x-on:click.prevent="persist()"
							>
								{{ trans('narsil::ui.apply') }}
							</x-narsil::ui.button.button-root>
						</div>
					</x-narsil::ui.card.card-footer>
				</x-narsil::ui.card.card-root>
			</x-narsil::ui.popover.popover-popup>
		</x-narsil::ui.popover.popover-positioner>
	</x-narsil::ui.popover.popover-portal>
</x-narsil::ui.popover.popover-root>
