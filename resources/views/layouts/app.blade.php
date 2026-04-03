<x-layouts::app.sidebar :title="$title ?? null">
    <flux:main>
        {{ $slot }}
    </flux:main>
</x-layouts::app.sidebar>

<script>
    window._broadcastingConfig = {
        key: {{ Js::from(config('broadcasting.connections.reverb.key')) }},
    }
</script>
