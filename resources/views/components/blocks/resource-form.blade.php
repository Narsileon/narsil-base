@php

	#region USE

	use Illuminate\Support\Arr;

	#endregion

@endphp

<main
	{{ $attributes->twMerge('h-full min-h-0 overflow-hidden') }}
>
	<x-narsil::ui.form.form-provider
		:default-language="$form->defaultLanguage ?? app()->getLocale()"
		:languages="$form->languages ?? []"
		class="flex h-full min-h-0 flex-col overflow-hidden"
	>
		<x-narsil::ui.form.form-root
			:action="$form->action"
			:enctype="$form->enctype ?? 'application/x-www-form-urlencoded'"
			:id="$form->id ?? 'fa-solid-clipboard-list'"
			:method="$form->method ?? 'POST'"
			class="relative h-full min-h-0 w-full grid-cols-12 items-center md:max-h-full md:min-h-full md:overflow-hidden"
		>
			<x-narsil::ui.section.section-root
				class="flex-3 col-span-12 h-full max-h-full min-h-0 overflow-hidden md:col-span-7 lg:col-span-8 2xl:col-span-9"
			>
				<x-narsil::ui.section.section-content
					class="flex min-h-0 flex-1 flex-col"
				>
					<x-narsil::ui.form.form-tabs
						:default-language="$form->defaultLanguage ?? app()->getLocale()"
						:form-data="$formData"
						:languages="$form->languages ?? []"
						:sidebar="$sidebar"
						:steps="$steps"
					>
						{{ $toolbar ?? '' }}
						<x-narsil::ui.form.form-save
							:form-id="$form->id ?? 'fa-solid-clipboard-list'"
							:has-model="$hasModel"
							:routes="$form->routes ?? []"
							:submit-label="$form->submitLabel ?? trans('narsil::ui.save')"
						/>
					</x-narsil::ui.form.form-tabs>
				</x-narsil::ui.section.section-content>
			</x-narsil::ui.section.section-root>
			<x-narsil::ui.section.section-root
				class="col-span-12 hidden h-full max-h-full min-h-full flex-1 overflow-y-auto border-t md:col-span-5 md:flex md:border-l md:border-t-0 lg:col-span-4 2xl:col-span-3"
			>
				<x-narsil::ui.section.section-content
					class="flex flex-col"
				>
					<div
						class="h-13 flex flex-row-reverse items-center justify-between gap-2 border-b px-4 py-2"
					>
						<div
							class="flex items-center gap-2"
						>
							{{ $toolbar ?? '' }}
							<x-narsil::ui.form.form-save
								:form-id="$form->id ?? 'fa-solid-clipboard-list'"
								:has-model="$hasModel"
								:routes="$form->routes ?? []"
								:submit-label="$form->submitLabel ?? trans('narsil::ui.save')"
							>
							</x-narsil::ui.form.form-save>
							@if ($hasModel)
								<x-narsil::blocks.form-menu
									:id="Arr::get($formData, 'id')"
									:routes="$form->routes ?? []"
								/>
							@endif
							{{ $status ?? '' }}
						</div>
					</div>
					{{ $publish ?? '' }}
					@if ($hasBlameData)
						<div
							class="grid items-start gap-4 border-b p-4"
						>
							<x-narsil::ui.form.form-blame
								:data="$formData"
							/>
						</div>
					@endif
					{{ $revisions ?? '' }}
					{{ $countries ?? '' }}
					@if ($form->languages ?? [])
						<x-narsil::ui.form.form-language
							:default-language="$form->defaultLanguage ?? app()->getLocale()"
							:languages="$form->languages"
							:value="$form->defaultLanguage ?? app()->getLocale()"
						/>
					@endif
					@if ($sidebar)
						<div
							class="grid gap-y-4 p-4"
						>
							@foreach ($sidebarElements as $element)
								<x-narsil::ui.form.form-element
									:element="$element['element']"
									:languages="$form->languages ?? []"
									:value="$element['value']"
								/>
							@endforeach
						</div>
					@endif
				</x-narsil::ui.section.section-content>
			</x-narsil::ui.section.section-root>
		</x-narsil::ui.form.form-root>
		<x-narsil::blocks.form-menu
			:actions-only="true"
			:id="Arr::get($formData, 'id')"
			:routes="$form->routes ?? []"
		/>
	</x-narsil::ui.form.form-provider>
</main>
