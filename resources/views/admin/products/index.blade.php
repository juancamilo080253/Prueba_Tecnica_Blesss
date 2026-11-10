<x-layouts::admin :title="$title ?? 'Clientes'">

    {{-- Migajas --}}
    <div class="flex justify-between items-center mb-4">

        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Home</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Productos</flux:breadcrumbs.item>
        </flux:breadcrumbs>

    </div>

    <div>
        <!-- Header principal -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-2">
            <div>
                <flux:heading size="xl" level="1">Catalogo de Productos</flux:heading>
                <flux:subheading>Gestiona los productos, precios y disponibilidad del inventario.</flux:subheading>
            </div>
            <div class="flex items-center gap-3">
                <flux:button href="{{ route('admin.products.create') }}" variant="primary" icon="plus">
                    Nuevo Producto
                </flux:button>
            </div>
        </div>

        <!-- Barra de Búsqueda y Filtros -->
        <flux:card class="mb-6 p-4 flex flex-col sm:flex-row gap-4 justify-between items-center">
            <!-- Input de Búsqueda con indicador de atajo de teclado -->
            <div class="w-full sm:w-96 relative">
                <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass"
                    placeholder="Buscar producto por nombre o código..." kbd="⌘K" clearable />
            </div>

            <!-- Selector de Paginación -->
            <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
                <span class="text-xs text-slate-500">Filas:</span>
                <flux:select wire:model.live="perPage" class="w-20">
                    <flux:select.option value="10">10</flux:select.option>
                    <flux:select.option value="25">25</flux:select.option>
                    <flux:select.option value="50">50</flux:select.option>
                </flux:select>
            </div>
        </flux:card>

        <flux:table>

            <flux:table.columns>
                <flux:table.column>Producto / Código</flux:table.column>
                <flux:table.column>Precio</flux:table.column>
                <flux:table.column>Stock por Talla</flux:table.column>
                <flux:table.column>Stock Total</flux:table.column>
                <flux:table.column>Estado</flux:table.column>
                <flux:table.column>Acciones</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($products as $product)
                    <flux:table.row>

                        {{-- Nombre del producto y código --}}
                        <flux:table.cell>
                            <div class="flex flex-col">
                                <span class="font-medium text-accent">{{ $product->name }}</span>
                                <span class="text-xs text-black">{{ $product->sku }}</span>
                            </div>
                        </flux:table.cell>

                        {{-- Precio --}}
                        <flux:table.cell variant="strong">{{ $product->formatted_price }}</flux:table.cell>

                        {{-- Tallas y Stock individual (Badges de Flux) --}}
                        <flux:table.cell>
                            <div class="flex flex-wrap items-center gap-1.5 max-w-xs">
                                @forelse ($product->variants->where('stock', '>', 0) as $variant)
                                    <flux:badge size="sm" :color="$variant->stock >= 5 ? 'zinc' : 'yellow'"
                                        inset="top bottom">
                                        <span class="font-semibold">{{ $variant->size->name }}:</span>
                                        <span class="ml-1">{{ $variant->stock }}</span>
                                    </flux:badge>
                                @empty
                                    <span class="text-xs text-slate-400 italic">Sin stock</span>
                                @endforelse
                            </div>
                        </flux:table.cell>

                        {{-- Stock Total --}}
                        <flux:table.cell class="font-medium text-slate-700">
                            {{ $product->total_stock }} unid.
                        </flux:table.cell>

                        {{-- Estado del producto --}}
                        <flux:table.cell class="py-0">
                            @if ($product->is_active)
                                <flux:badge color="green" size="sm">Activo</flux:badge>
                            @else
                                <flux:badge color="red" size="sm">Inactivo</flux:badge>
                            @endif
                        </flux:table.cell>

                        <flux:table.cell class="text-right">
                            <flux:dropdown>
                                <flux:button variant="subtle" size="sm" icon="ellipsis-horizontal"
                                    inset="top bottom" />

                                <flux:menu>

                                    <flux:menu.item href="{{ route('admin.products.edit', $product) }}"
                                        icon="pencil-square">
                                        Editar
                                    </flux:menu.item>

                                    <flux:menu.separator />

                                    <form class="delete-form" action="{{ route('admin.products.destroy', $product) }}" 
                                        method="post">

                                        @csrf
                                        @method('DELETE')

                                        <flux:menu.item type="submit" variant="danger" icon="trash">
                                            Eliminar
                                        </flux:menu.item>

                                    </form>

                                </flux:menu>

                            </flux:dropdown>
                        </flux:table.cell>

                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="6" class="py-12 text-center text-slate-400">
                            No hay productos para mostrar.
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse

            </flux:table.rows>

        </flux:table>

    </div>

    {{-- Paginacion --}}
    <div class="mt-4">
        {{ $products->links() }}
    </div>

    @push('js')
        <script>
            document.querySelectorAll('.delete-form').forEach(form => {
                form.addEventListener('submit', (e) => {
                    e.preventDefault();

                    Swal.fire({
                        title: "¿Estas Seguro?",
                        text: "No podrás revertir esto!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Sí, eliminarlo!",
                        cancelButtonText: "Cancelar"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                })
            })
        </script>
    @endpush

</x-layouts::admin>
