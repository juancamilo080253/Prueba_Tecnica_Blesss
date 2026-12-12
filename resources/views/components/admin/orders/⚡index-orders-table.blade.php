<?php

use Livewire\Component;
use App\Models\Order;

new class extends Component {
    public $search = '';

    public $sort = 'id';
    public $direction = 'desc';

    public function with()
    {
        return [
            'orders' => Order::query()
                ->with('customer') // <-- Elimina las 9 consultas N+1 del @foreach
                ->when($this->search, function ($query) {
                    $query->where(function ($q) {
                        $q->where('id', 'like', "%{$this->search}%")
                        ->orWhereHas('customer', function ($customerQuery) {
                            $customerQuery->where('name', 'like', "%{$this->search}%")
                            ->orWhere('document_number', 'like', "%{$this->search}%");
                        });
                    });
                })
                ->orderBy($this->sort, $this->direction)
                ->paginate(),
        ];
    }
};
?>

<div>
    {{-- Knowing is not enough; we must apply. Being willing is not enough; we must do. - Leonardo da Vinci --}}

    <!-- Buscador y Filtros -->
    <flux:card class="mb-6 p-4 flex flex-col sm:flex-row gap-4 justify-between items-center">
        <div class="w-full sm:w-96">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass"
                placeholder="Buscar por ID de pedido o cliente..." kbd="⌘K" clearable />
        </div>

        <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
            <span class="text-xs text-slate-500">Filas:</span>

            <flux:select wire:model.live="perPage" class="w-20">
                <flux:select.option value="10">10</flux:select.option>
                <flux:select.option value="25">25</flux:select.option>
                <flux:select.option value="50">50</flux:select.option>
            </flux:select>
        </div>
    </flux:card>

    <!-- Tabla de Pedidos -->
    <flux:table>
        <flux:table.columns>
            <flux:table.column>N° Pedido</flux:table.column>
            <flux:table.column>Cliente</flux:table.column>
            <flux:table.column>Fecha</flux:table.column>
            <flux:table.column>Estado</flux:table.column>
            <flux:table.column class="text-right">Total General</flux:table.column>
            <flux:table.column class="text-right">Acciones</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($orders as $order)
                <flux:table.row :key="$order->id">
                    {{-- Número de Pedido --}}
                    <flux:table.cell>
                        <span class="font-medium text-accent">
                            #{{ $order->id }}
                        </span>
                    </flux:table.cell>

                    {{-- Cliente --}}
                    <flux:table.cell>
                        <div class="flex flex-col">
                            <span class="font-medium text-slate-800 text-sm">
                                {{ $order->customer->name }}
                            </span>

                            <span class="text-xs text-slate-400 font-mono">
                                Doc: {{ $order->customer->document_number }}
                            </span>
                        </div>
                    </flux:table.cell>

                    {{-- Fecha --}}
                    <flux:table.cell class="text-slate-500 text-xs">
                        {{ $order->created_at->format('j M Y, g:i A') }}
                    </flux:table.cell>

                    {{-- Estado con Badges de Flux --}}
                    <flux:table.cell>
                        @switch($order->status)
                            @case('completed')
                                <flux:badge color="green" size="sm">Completado</flux:badge>
                            @break

                            @case('processing')
                                <flux:badge color="sky" size="sm">En Proceso</flux:badge>
                            @break

                            @case('pending')
                                <flux:badge color="yellow" size="sm">Pendiente</flux:badge>
                            @break

                            @case('cancelled')
                                <flux:badge color="red" size="sm">Cancelado</flux:badge>
                            @break
                        @endswitch
                    </flux:table.cell>

                    {{-- Total --}}
                    <flux:table.cell class="font-mono font-bold text-slate-800">
                        $ {{ number_format($order->total_amount, 0, ',', '.') }}
                    </flux:table.cell>

                    {{-- Acciones --}}
                    <flux:table.cell class="text-right">
                        <flux:dropdown align="end">
                            <flux:button variant="subtle" size="sm" icon="ellipsis-horizontal"
                                inset="top bottom" />

                            <flux:menu>
                                <flux:menu.item href="{{ route('admin.orders.show', $order) }}" icon="eye">
                                    Ver Detalle
                                </flux:menu.item>

                                <flux:menu.separator />

                                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <flux:menu.item type="submit" variant="danger" icon="trash">
                                        Anular Pedido
                                    </flux:menu.item>
                                </form>
                            </flux:menu>
                        </flux:dropdown>
                    </flux:table.cell>
                </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="6" class="py-12 text-center text-slate-400">
                            <div class="flex flex-col items-center justify-center">
                                <flux:icon.shopping-bag class="w-10 h-10 mb-2 opacity-40" />
                                <p class="text-sm font-medium text-slate-600">No se encontraron pedidos</p>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>

        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    </div>
