<x-layouts::admin :title="$title ?? 'Tallas'">

    {{-- Migajas --}}
    <div class="flex justify-between items-center mb-4">
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Home</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Tallas</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </div>

    <!-- Header principal -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-2">
        <div>
            <flux:heading size="xl" level="1">Gestión de Tallas</flux:heading>
            <flux:subheading>Administra las tallas disponibles para los productos.</flux:subheading>
        </div>

        <div class="flex items-center gap-3">
            <flux:button href="{{ route('admin.sizes.create') }}" variant="primary" icon="plus">
                Nueva Talla
            </flux:button>
        </div>
    </div>

    <flux:table>

        <flux:table.columns>
            <flux:table.column>Nombre</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($sizes as $size)
                <flux:table.row>

                    {{-- Nombre de la talla --}}
                    <flux:table.cell>
                        <div class="flex flex-col text-center">
                            <span class="font-medium text-accent">{{ $size->name }}</span>
                        </div>
                    </flux:table.cell>

                    <flux:table.cell class="text-right">
                        <flux:dropdown>
                            <flux:button variant="subtle" size="sm" icon="ellipsis-horizontal"
                                inset="top bottom" />

                            <flux:menu>

                                <flux:menu.item href="{{ route('admin.sizes.edit', $size) }}"
                                    icon="pencil">
                                    Editar
                                </flux:menu.item>

                                <flux:menu.item wire:click="$emit('deleteSize', {{ $size->id }})"
                                    icon="trash" color="red">
                                    Eliminar
                                </flux:menu.item>

                            </flux:menu>
                        </flux:dropdown>
                    </flux:table.cell>

                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="6" class="py-12 text-center text-slate-400">
                        No hay tallas para mostrar.
                    </flux:table.cell>
                </flux:table.row>
            @endforelse

        </flux:table.rows>

    </flux:table>


</x-layouts::admin>
