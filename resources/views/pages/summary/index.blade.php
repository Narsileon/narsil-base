@extends('narsil::layouts.auth')

@section('body')
    <main class="min-h-full space-y-6 p-6">
        <x-narsil::ui.heading.heading-root level="h1" variant="h4">
            {{ $title }}
        </x-narsil::ui.heading.heading-root>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($items as $item)
                <x-narsil::ui.card.card-root>
                    <a
                        class="flex min-h-40 flex-col items-center justify-center gap-4 p-6 text-center transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-ring"
                        href="{{ $item['href'] }}"
                        wire:navigate
                    >
                        <x-narsil::ui.icon.icon-root class="size-8" :name="$item['icon']" />
                        <x-narsil::ui.heading.heading-root level="h2" variant="h5">
                            {{ $item['name'] }}
                        </x-narsil::ui.heading.heading-root>
                    </a>
                </x-narsil::ui.card.card-root>
            @endforeach
        </div>
    </main>
@endsection
