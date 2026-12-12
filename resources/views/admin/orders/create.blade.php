<x-layouts::admin>

    {{-- Migajas --}}
    <div class="flex justify-between items-center mb-4">
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Home</flux:breadcrumbs.item>
            <flux:breadcrumbs.item href="{{ route('admin.orders.index') }}">Pedidos</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Nuevo Pedido</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </div>

    <!-- Header principal -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-2">
        <div>
            <flux:heading size="xl" level="1">Registrar Nuevo Pedido</flux:heading>
            <flux:subheading>Asocia un cliente y agrega los productos con sus respectivas tallas.</flux:subheading>
        </div>
        <flux:button href="{{ route('admin.orders.index') }}" variant="subtle" icon="arrow-left">
            Volver a la lista
        </flux:button>
    </div>

    <div class="max-w-6xl mx-auto">

        <!-- Columna Izquierda: Selección de Datos e Ítems (2 Cols) -->
        @livewire('admin.orders.create-order-items')


</x-layouts::admin>
