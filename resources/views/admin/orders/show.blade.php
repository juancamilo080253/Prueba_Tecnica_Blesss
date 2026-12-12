<x-layouts::admin title="Detalle del Pedido #{{ $order->id }}">

    {{-- Migajas de pan --}}
    <div class="flex justify-between items-center mb-4">
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Home</flux:breadcrumbs.item>
            <flux:breadcrumbs.item href="{{ route('admin.orders.index') }}">Pedidos</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Pedido #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </div>

    {{-- Header Principal --}}
    <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-center gap-3">
            <div>
                <div class="flex items-center gap-3">
                    <flux:heading size="xl" level="1">
                        Pedido #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                    </flux:heading>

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

                </div>

                <flux:subheading>
                    Registrado el {{ $order->created_at->format('d/m/Y \a \l\a\s h:i A') }}
                </flux:subheading>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <flux:button href="{{ route('admin.orders.index') }}" variant="subtle" icon="arrow-left">
                Volver a pedidos
            </flux:button>
        </div>
    </div>

    <div class="w-full space-y-6">

        <!-- Card 1: Información del Cliente -->
        <flux:card class="space-y-4">
            <flux:heading size="lg">1. Datos del Cliente</flux:heading>
            <flux:separator variant="subtle" />

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-1">
                <div>
                    <span class="text-xs text-slate-400 block">Nombre / Razón Social</span>
                    <span class="text-sm font-medium text-zinc-900 dark:text-white">
                        {{ $order->customer->name }}
                    </span>
                </div>

                <div>
                    <span class="text-xs text-slate-400 block">Documento</span>
                    <span class="text-sm font-mono text-zinc-700 dark:text-zinc-300">
                        {{ $order->customer->document_type }} {{ $order->customer->document_number }}
                    </span>
                </div>

                <div>
                    <span class="text-xs text-slate-400 block">Correo Electrónico</span>
                    <span class="text-sm text-zinc-700 dark:text-zinc-300">
                        {{ $order->customer->email }}
                    </span>
                </div>

                <div>
                    <span class="text-xs text-slate-400 block">Teléfono / Dirección</span>
                    <span class="text-sm text-zinc-700 dark:text-zinc-300">
                        {{ $order->customer->phone }} — {{ $order->customer->address }}
                    </span>
                </div>
            </div>
        </flux:card>

        <!-- Card 2: Detalle de Productos Comprados -->
        <flux:card class="space-y-4">
            <div class="flex items-center justify-between">
                <flux:heading size="lg">2. Productos del Pedido</flux:heading>
                <flux:badge color="zinc">{{ $order->orderDetails->count() }} ítem(s)</flux:badge>
            </div>
            <flux:separator variant="subtle" />

            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Producto</flux:table.column>
                    <flux:table.column>Talla</flux:table.column>
                    <flux:table.column>Precio Unitario</flux:table.column>
                    <flux:table.column class="text-center">Cantidad</flux:table.column>
                    <flux:table.column class="text-right">Subtotal</flux:table.column>
                </flux:table.columns>

                <flux:table.rows>
                    @foreach ($order->orderDetails as $detail)
                        <flux:table.row :key="$detail->id">
                            <!-- Producto + SKU -->
                            <flux:table.cell class="flex items-center gap-3">
                                <flux:avatar size="sm"
                                    src="https://media.istockphoto.com/id/1354031012/es/foto/maqueta-de-camiseta-roja-masculina-como-plantilla-de-dise%C3%B1o-camiseta-en-blanco-aislado-sobre.jpg?s=612x612&w=0&k=20&c=HrZNLif8RCwVxkHM8wqqHMaE62pMaSq4ahsYZJsVXyc=" />
                                <div class="flex flex-col">
                                    <span class="font-medium">{{ $detail->variant->product->name }}</span>
                                    <span
                                        class="text-xs text-slate-400 font-mono">{{ $detail->variant->product->sku }}</span>
                                </div>
                            </flux:table.cell>

                            <!-- Talla -->
                            <flux:table.cell>
                                <flux:badge size="sm" color="zinc">
                                    {{ $detail->variant->size->name }}
                                </flux:badge>
                            </flux:table.cell>

                            <!-- Precio histórico guardado en order_details -->
                            <flux:table.cell>
                                ${{ number_format($detail->unit_price, 2) }}
                            </flux:table.cell>

                            <!-- Cantidad -->
                            <flux:table.cell class="text-center font-semibold">
                                {{ $detail->quantity }}
                            </flux:table.cell>

                            <!-- Subtotal -->
                            <flux:table.cell variant="strong" class="text-right">
                                ${{ number_format($detail->subtotal, 2) }}
                            </flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>

            <!-- Resumen Total -->
            <div class="pt-4 border-t border-zinc-200 flex justify-end">
                <div class="w-full sm:w-64 space-y-2">
                    <div class="flex justify-between text-sm text-slate-500">
                        <span>Total de unidades:</span>
                        <span class="font-medium text-zinc-800 dark:text-zinc-200">
                            {{ $order->orderDetails->sum('quantity') }}
                        </span>
                    </div>

                    <flux:separator variant="subtle" />

                    <div class="flex justify-between items-baseline pt-1">
                        <span class="text-base font-semibold text-zinc-900 dark:text-white">Total Pagado:</span>
                        <span class="text-2xl font-bold text-zinc-900 dark:text-white">
                            ${{ number_format($order->total_amount, 2) }}
                        </span>
                    </div>
                </div>
            </div>
        </flux:card>

    </div>

</x-layouts::admin>
