<x-layouts.app.sidebar :title="$title ?? null">
    <flux:main>
        {{ $slot }}
        <script src="{{ mix('js/app.js') }}" defer></script>
    </flux:main>
</x-layouts.app.sidebar>
