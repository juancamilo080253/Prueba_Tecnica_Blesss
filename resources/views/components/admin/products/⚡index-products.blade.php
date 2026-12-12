<?php

use Livewire\Component;
use App\Models\Product;

new class extends Component
{
    public $search = '';
    public $sort = 'id', $direction = 'desc';

    public function with(){

        return [
            'products' => Product::query()
            ->with([
                'variants' => fn ($query) => $query->with('size')->orderBy('size_id'),
            ])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                      ->orWhere('sku', 'like', "%{$this->search}%");
                });
            })
            ->orderBy($this->sort, $this->direction)
            ->paginate(),

        ];
    }
};
?>

<div>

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

    {{-- Paginacion --}}
    <div class="mt-4">
        {{ $products->links() }}
    </div>

</div>
