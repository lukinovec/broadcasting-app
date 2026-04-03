<x-layouts::app.sidebar :title="$title ?? null">
    <flux:main>
        {{ $slot }}
    </flux:main>
</x-layouts::app.sidebar>

<script>
    window.tenantKey = {{ Js::from(tenant()?->getTenantKey()) }}
</script>
