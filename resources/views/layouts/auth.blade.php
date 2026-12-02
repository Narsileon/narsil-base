@php

	#region USE

	use Illuminate\Support\Arr;
	use Illuminate\Support\Str;
	use Narsil\Base\Enums\RequestMethodEnum;
	use Narsil\Base\Enums\ThemeEnum;
	use Narsil\Base\Models\Users\UserConfiguration;

	#endregion

@endphp

<!DOCTYPE
	html
>
<html
	data-color="{{ session(UserConfiguration::COLOR, $defaultColor) }}"
	data-theme="{{ session(UserConfiguration::THEME, ThemeEnum::SYSTEM->value) }}"
	lang="{{ Str::replace('_', '-', app()->getLocale()) }}"
	style="--radius: {{ session(UserConfiguration::RADIUS, $defaultRadius) }}rem;"
>

<head>
	<meta
		charset="utf-8"
	>
	<title>
		{{ $title ?? 'Narsil' }}
	</title>
	<meta
		content="{{ $description ?? '' }}"
		name="description"
	>
	<meta
		content="noindex, nofollow"
		name="robots"
	>
	<meta
		content="width=device-width, initial-scale=1.0, maximum-scale=5.0"
		name="viewport"
	>
	<link
		href="/favicon.svg"
		rel="icon"
	>
	<script>
		(() => {
			const root = document.documentElement;

			const applyAppearance = () => {
				const theme = root.dataset.theme;
				const isDark = theme === 'dark' || (theme === 'system' && window.matchMedia(
					'(prefers-color-scheme: dark)').matches);

				root.classList.toggle('dark', isDark);
				root.classList.toggle('light', !isDark);
			};

			applyAppearance();
			document.addEventListener('livewire:navigating', (event) => {
				event.detail.onSwap(applyAppearance);
			});
			document.addEventListener('livewire:navigated', applyAppearance);
		})();
	</script>
	@vite(['resources/css/backend.css', 'resources/js/backend-livewire.ts'])
	@livewireStyles
</head>

<body
	class="bg-background text-foreground min-h-screen antialiased"
>
	<x-narsil::blocks.sidebar.sidebar-provider>
		@if ($auth)
			<x-narsil::blocks.sidebar.sidebar-root
				:name="$sidebarName"
				:navigation="$navigation"
				:sidebar="Arr::get($navigation, 'sidebars.' . $sidebarName, [])"
			/>
		@endif
		<main
			class="relative flex min-w-0 flex-1 flex-col overflow-hidden"
		>
			<header
				class="h-13 bg-background sticky top-0 z-10 flex items-center border-b shadow"
			>
				<div
					class="text-foreground flex h-full w-full items-center gap-2 pl-2 pr-4 md:pl-4"
				>
					@if ($auth)
						<button
							aria-label="{{ trans('narsil::ui.menu') }}"
							class="hover:bg-accent hover:text-primary inline-flex size-9 shrink-0 cursor-pointer items-center justify-center rounded-md transition-colors md:hidden"
							type="button"
							x-on:click="openSidebar()"
						>
							<x-narsil::ui.icon.icon-root
								name="fa-regular-bars"
							/>
						</button>
						@if ($__env->hasSection('hideBreadcrumb'))
							<div
								class="grow"
							></div>
						@else
							<x-narsil::ui.separator.separator-root
								class="md:hidden"
								orientation="vertical"
							/>
							<x-narsil::blocks.breadcrumb.breadcrumb-root
								:breadcrumb="Arr::get($navigation, 'breadcrumb', [])"
								class="grow pl-2 md:pl-0"
							/>
						@endif
						<x-narsil::blocks.bookmarks.bookmarks-root
							:breadcrumb="Arr::get($navigation, 'breadcrumb', [])"
						/>
					@else
						<x-narsil::ui.logo.logo-root>
							<x-narsil::ui.logo.logo-icon />
						</x-narsil::ui.logo.logo-root>
						<div
							class="grow"
						></div>
					@endif
					<x-narsil::ui.dropdown-menu.dropdown-menu-root>
						<x-narsil::ui.dropdown-menu.dropdown-menu-trigger
							aria-label="{{ trans('narsil::ui.user_menu') }}"
							class="hover:bg-accent hover:text-primary focus-visible:ring-ring inline-flex size-9 items-center justify-center rounded-full transition-colors focus-visible:outline-none focus-visible:ring-2"
						>
							<x-narsil::ui.avatar.avatar-root>
								@if (Arr::get($auth, 'avatar'))
									<x-narsil::ui.avatar.avatar-image
										:src="$auth->avatar"
										alt="{{ Arr::get($auth, 'full_name', 'User') }}"
									/>
								@endif
								<x-narsil::ui.avatar.avatar-fallback>
									<x-narsil::ui.icon.icon-root
										name="fa-solid-user"
									/>
								</x-narsil::ui.avatar.avatar-fallback>
							</x-narsil::ui.avatar.avatar-root>
						</x-narsil::ui.dropdown-menu.dropdown-menu-trigger>
						<x-narsil::ui.dropdown-menu.dropdown-menu-portal>
							<x-narsil::ui.dropdown-menu.dropdown-menu-positioner
								align="end"
							>
								<x-narsil::ui.dropdown-menu.dropdown-menu-popup
									class="border"
								>
									@foreach ($menu as $item)
										@if (in_array($item['id'] ?? null, ['login', 'logout'], true))
											<livewire:narsil-theme />
											<x-narsil::ui.dropdown-menu.dropdown-menu-separator />
										@endif
										@if (($item['id'] ?? null) === 'settings')
											<x-narsil::ui.dropdown-menu.dropdown-menu-item
												x-on:click="$dispatch('open-user-settings')"
											>
												<x-narsil::ui.icon.icon-root
													:name="$item['icon'] ?? ''"
													class="text-primary size-5"
												/>
												{{ $item['label'] }}
											</x-narsil::ui.dropdown-menu.dropdown-menu-item>
										@elseif (
											($item['method'] ?? RequestMethodEnum::GET->value) ===
												RequestMethodEnum::GET->value)
											<x-narsil::ui.dropdown-menu.dropdown-menu-item
												:href="route($item['route'], $item['parameters'] ?? [])"
												wire:navigate
											>
												<x-narsil::ui.icon.icon-root
													:name="$item['icon'] ?? ''"
													class="text-primary size-5"
												/>
												{{ $item['label'] }}
											</x-narsil::ui.dropdown-menu.dropdown-menu-item>
										@else
											<form
												action="{{ route($item['route'], $item['parameters'] ?? []) }}"
												method="POST"
											>
												@csrf
												@if (
													($item['method'] ?? RequestMethodEnum::GET->value) !==
														RequestMethodEnum::POST->value)
													@method($item['method'])
												@endif
												<x-narsil::ui.dropdown-menu.dropdown-menu-item
													class="w-full"
													type="submit"
												>
													<x-narsil::ui.icon.icon-root
														:name="$item['icon'] ?? ''"
														class="text-primary size-5"
													/>
													{{ $item['label'] }}
												</x-narsil::ui.dropdown-menu.dropdown-menu-item>
											</form>
										@endif
									@endforeach
								</x-narsil::ui.dropdown-menu.dropdown-menu-popup>
							</x-narsil::ui.dropdown-menu.dropdown-menu-positioner>
						</x-narsil::ui.dropdown-menu.dropdown-menu-portal>
					</x-narsil::ui.dropdown-menu.dropdown-menu-root>
				</div>
			</header>
			<div
				class="relative h-[calc(100vh-3.25rem)] overflow-y-auto"
			>
				@yield('body')
			</div>
		</main>
	</x-narsil::blocks.sidebar.sidebar-provider>
	@if (!$__env->hasSection('hideUserSettings'))
		<livewire:narsil-user-settings />
	@endif
	@if (session('error') || session('success'))
		<x-narsil::blocks.toast.toast-root
			:messages="[
			    'error' => session('error'),
			    'success' => session('success'),
			]"
		/>
	@endif
	@livewireScriptConfig
</body>

</html>
