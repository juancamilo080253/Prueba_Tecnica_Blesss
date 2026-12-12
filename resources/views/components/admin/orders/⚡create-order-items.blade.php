<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Variant; // O ProductVariant, según el nombre de tu modelo
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Support\Facades\DB;

new class extends Component {

    use WithPagination;

    // Barra de busqueda para filtrar productos por nombre o SKU
    public $search = '';
    public $customer = null;

    // Guarda la variante (talla) seleccionada por cada producto: [product_id => variant_id]
    public array $selectedVariants = [];

    // Guarda la cantidad elegida por cada producto antes de agregar: [product_id => cantidad]
    public array $quantities = [];

    // Lista de ítems agregados al pedido: [variant_id => [...]]
    public array $cart = [];

    // Reinicia la paginación al escribir en el buscador
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    // Selecciona o deselecciona una talla al hacer clic en el badge
    public function selectVariant(int $productId, int $variantId): void
    {
        if (($this->selectedVariants[$productId] ?? null) === $variantId) {
            unset($this->selectedVariants[$productId], $this->quantities[$productId]);
            return;
        }

        $this->selectedVariants[$productId] = $variantId;
        $this->quantities[$productId] = 1;
    }

    // Aumenta cantidad validando contra el stock real
    public function incrementQty(int $productId, int $maxStock): void
    {
        $current = $this->quantities[$productId] ?? 1;
        $variantId = $this->selectedVariants[$productId] ?? null;
        $alreadyInCart = $this->cart[$variantId]['quantity'] ?? 0;

        if (($current + $alreadyInCart) < $maxStock) {
            $this->quantities[$productId] = $current + 1;
        }
    }

    // Disminuye cantidad (mínimo 1)
    public function decrementQty(int $productId): void
    {
        $current = $this->quantities[$productId] ?? 1;
        if ($current > 1) {
            $this->quantities[$productId] = $current - 1;
        }
    }

    // Agrega la talla seleccionada con su cantidad al carrito del pedido
    public function addToCart(int $productId): void
    {
        $variantId = $this->selectedVariants[$productId] ?? null;
        if (!$variantId) return;

        $variant = Variant::with(['product', 'size'])->findOrFail($variantId);
        $qtyToAdd = $this->quantities[$productId] ?? 1;
        $currentInCart = $this->cart[$variantId]['quantity'] ?? 0;

        if (($currentInCart + $qtyToAdd) > $variant->stock) {
            $this->addError("stock_{$productId}", "Stock máximo alcanzado ({$variant->stock}).");
            return;
        }

        $newQty = $currentInCart + $qtyToAdd;
        $unitPrice = (float) $variant->product->base_price; // Ajusta si tu columna de precio se llama distinto

        $this->cart[$variantId] = [
            'variant_id'   => $variant->id,
            'product_name' => $variant->product->name,
            'sku'          => $variant->product->sku,
            'size_name'    => $variant->size->name,
            'unit_price'   => $unitPrice,
            'quantity'     => $newQty,
            'subtotal'     => $newQty * $unitPrice,
            'max_stock'    => $variant->stock,
        ];

        // Limpia la selección temporal de esa fila
        unset($this->selectedVariants[$productId], $this->quantities[$productId]);
    }

    // Ajustar cantidad directamente dentro del carrito
    public function updateCartQty(int $variantId, int $delta): void
    {
        if (!isset($this->cart[$variantId])) return;

        $newQty = $this->cart[$variantId]['quantity'] + $delta;

        if ($newQty <= 0) {
            $this->removeFromCart($variantId);
            return;
        }

        if ($newQty <= $this->cart[$variantId]['max_stock']) {
            $this->cart[$variantId]['quantity'] = $newQty;
            $this->cart[$variantId]['subtotal'] = $newQty * $this->cart[$variantId]['unit_price'];
        }
    }

    public function removeFromCart(int $variantId): void
    {
        unset($this->cart[$variantId]);
    }

    // Propiedad computada para sumar automáticamente el total del pedido
    public function getTotalProperty(): float
    {
        return array_sum(array_column($this->cart, 'subtotal'));
    }

    public function saveOrder(): void
    {
        $this->validate([
            'customer' => 'required|exists:customers,id',
            'cart'     => 'required|array|min:1',
        ], [
            'customer.required' => 'Debes seleccionar un cliente.',
            'cart.min'          => 'Agrega al menos un producto al pedido.',
        ]);

        DB::transaction(function () {
            $order = Order::create([
                'customer_id'  => $this->customer,
                'status'       => 'processing',
                'total_amount' => $this->total,
            ]);

            foreach ($this->cart as $item) {
                OrderDetail::create([
                    'order_id'     => $order->id,
                    'variant_id'   => $item['variant_id'], // Ajusta el nombre de columna si usas product_variant_id
                    'quantity'     => $item['quantity'],
                    'unit_price'   => $item['unit_price'],
                    'subtotal'     => $item['subtotal'],
                ]);

                Variant::where('id', $item['variant_id'])->decrement('stock', $item['quantity']);
            }
        });

        session()->flash('swal', [
            'icon'  => 'success',
            'title' => '¡Pedido Creado!',
            'text'  => 'El pedido se registró y el stock fue actualizado.',
        ]);

        $this->redirectRoute('admin.orders.index');
    }

    public function with(): array
    {
        return [
            'products' => Product::query()
                ->when($this->search, function ($query) {
                    $query->where('name', 'like', "%{$this->search}%")
                          ->orWhere('sku', 'like', "%{$this->search}%");
                })
                ->latest('id')
                ->with([
                    'variants' => fn($query) => $query->with('size')->orderBy('size_id'),
                ])
                ->paginate(5),

            'customers' => Customer::orderBy('name')->get(),
        ];
    }
};
?>

<div class="w-full space-y-6">

    <!-- Card 1: Selección del Cliente -->
    <flux:card class="space-y-4">
        <flux:heading size="lg">1. Datos del Cliente</flux:heading>
        <flux:separator variant="subtle" />

        <x-ts-select.styled 
            label="Seleccionar Cliente" 
            wire:model.live="customer" 
            :options="$customers"
            select="label:name|value:id" 
            searchable 
            placeholder="Escribe el nombre o cédula del cliente..." 
        />
        @error('customer')
            <p class="text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </flux:card>

    <!-- Card 2: Selección de Productos -->
    <flux:card class="space-y-4">
        <flux:heading size="lg">2. Productos</flux:heading>
        <flux:separator variant="subtle" />

        <div class="space-y-4">
            <flux:input 
                wire:model.live.debounce.300ms="search" 
                icon="magnifying-glass"
                placeholder="Buscar producto por nombre o SKU..." 
                clearable 
            />

            <flux:table :paginate="$products">
                <flux:table.columns>
                    <flux:table.column>Producto</flux:table.column>
                    <flux:table.column>Selecciona una Talla</flux:table.column>
                    <flux:table.column>Precio</flux:table.column>
                    <flux:table.column class="text-right">Cantidad / Agregar</flux:table.column>
                </flux:table.columns>

                <flux:table.rows>
                    @foreach ($products as $product)
                        @php
                            $activeVariantId = $selectedVariants[$product->id] ?? null;
                            $activeVariant = $activeVariantId 
                                ? $product->variants->firstWhere('id', $activeVariantId) 
                                : null;
                        @endphp

                        <flux:table.row :key="$product->id">
                            <!-- Producto -->
                            <flux:table.cell class="flex items-center gap-3">
                                <flux:avatar size="sm"
                                    src="https://media.istockphoto.com/id/1354031012/es/foto/maqueta-de-camiseta-roja-masculina-como-plantilla-de-dise%C3%B1o-camiseta-en-blanco-aislado-sobre.jpg?s=612x612&w=0&k=20&c=HrZNLif8RCwVxkHM8wqqHMaE62pMaSq4ahsYZJsVXyc=" />
                                <div class="flex flex-col">
                                    <span class="font-medium">{{ $product->name }}</span>
                                    <span class="text-xs text-slate-400 font-mono">{{ $product->sku }}</span>
                                </div>
                            </flux:table.cell>

                            <!-- Tallas clicables -->
                            <flux:table.cell>
                                <div class="flex flex-wrap gap-1.5">
                                    @forelse ($product->variants->where('stock', '>', 0) as $variant)
                                        @php
                                            $isSelected = $activeVariantId === $variant->id;
                                        @endphp

                                        <button 
                                            type="button"
                                            wire:click="selectVariant({{ $product->id }}, {{ $variant->id }})"
                                            class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium border transition cursor-pointer
                                                {{ $isSelected 
                                                    ? 'bg-zinc-900 text-white border-zinc-900 dark:bg-white dark:text-zinc-900' 
                                                    : 'bg-zinc-50 text-zinc-700 border-zinc-200 hover:bg-zinc-100' }}"
                                        >
                                            <span class="font-bold">{{ $variant->size->name }}</span>
                                            <span class="ml-1 opacity-75">({{ $variant->stock }})</span>
                                        </button>
                                    @empty
                                        <span class="text-xs text-slate-400 italic">Sin stock</span>
                                    @endforelse
                                </div>

                                @error("stock_{$product->id}")
                                    <span class="block text-xs text-rose-600 mt-1">{{ $message }}</span>
                                @enderror
                            </flux:table.cell>

                            <!-- Precio -->
                            <flux:table.cell variant="strong">
                                {{ $product->formatted_price }}
                            </flux:table.cell>

                            <!-- Controles de cantidad y botón Agregar -->
                            <flux:table.cell class="text-right">
                                @if ($activeVariant)
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <div class="inline-flex items-center border border-zinc-200 rounded-lg overflow-hidden">
                                            <button 
                                                type="button" 
                                                wire:click="decrementQty({{ $product->id }})"
                                                class="px-2.5 py-1 text-sm font-bold hover:bg-zinc-100 cursor-pointer"
                                            >-</button>

                                            <span class="px-2.5 py-1 text-xs font-semibold min-w-[28px] text-center">
                                                {{ $quantities[$product->id] ?? 1 }}
                                            </span>

                                            <button 
                                                type="button" 
                                                wire:click="incrementQty({{ $product->id }}, {{ $activeVariant->stock }})"
                                                class="px-2.5 py-1 text-sm font-bold hover:bg-zinc-100 cursor-pointer"
                                            >+</button>
                                        </div>

                                        <flux:button 
                                            size="sm" 
                                            variant="primary" 
                                            icon="plus"
                                            wire:click="addToCart({{ $product->id }})"
                                        >
                                            Agregar
                                        </flux:button>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400">Elige una talla</span>
                                @endif
                            </flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>
        </div>
    </flux:card>

    <!-- Card 3: Resumen / Detalle del Pedido -->
    <flux:card class="space-y-4">
        <div class="flex items-center justify-between">
            <flux:heading size="lg">3. Detalle del Pedido</flux:heading>
            <flux:badge color="zinc">{{ count($cart) }} ítem(s)</flux:badge>
        </div>
        <flux:separator variant="subtle" />

        @if (count($cart) > 0)
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Producto</flux:table.column>
                    <flux:table.column>Talla</flux:table.column>
                    <flux:table.column>Precio Unit.</flux:table.column>
                    <flux:table.column>Cantidad</flux:table.column>
                    <flux:table.column>Subtotal</flux:table.column>
                    <flux:table.column></flux:table.column>
                </flux:table.columns>

                <flux:table.rows>
                    @foreach ($cart as $variantId => $item)
                        <flux:table.row :key="'cart-'.$variantId">
                            <flux:table.cell class="font-medium">{{ $item['product_name'] }}</flux:table.cell>
                            <flux:table.cell>
                                <flux:badge size="sm" color="zinc">{{ $item['size_name'] }}</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell>${{ number_format($item['unit_price'], 2) }}</flux:table.cell>
                            <flux:table.cell>
                                <div class="inline-flex items-center border border-zinc-200 rounded-lg">
                                    <button type="button" wire:click="updateCartQty({{ $variantId }}, -1)" class="px-2 py-0.5 hover:bg-zinc-100 cursor-pointer">-</button>
                                    <span class="px-2.5 text-xs font-semibold">{{ $item['quantity'] }}</span>
                                    <button type="button" wire:click="updateCartQty({{ $variantId }}, 1)" class="px-2 py-0.5 hover:bg-zinc-100 cursor-pointer">+</button>
                                </div>
                            </flux:table.cell>
                            <flux:table.cell variant="strong">
                                ${{ number_format($item['subtotal'], 2) }}
                            </flux:table.cell>
                            <flux:table.cell class="text-right">
                                <flux:button 
                                    variant="ghost" 
                                    size="sm" 
                                    icon="trash" 
                                    class="text-rose-600"
                                    wire:click="removeFromCart({{ $variantId }})"
                                />
                            </flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>

            <!-- Total y Botón Guardar -->
            <div class="pt-4 border-t border-zinc-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <span class="text-sm text-slate-500">Total a Pagar:</span>
                    <p class="text-2xl font-bold text-zinc-900 dark:text-white">
                        ${{ number_format($this->total, 2) }}
                    </p>
                </div>

                <flux:button variant="primary" icon="check" wire:click="saveOrder">
                    Confirmar y Guardar Pedido
                </flux:button>
            </div>
        @else
            <div class="py-8 text-center text-slate-400">
                <p class="text-sm">Aún no has agregado productos a este pedido.</p>
                <p class="text-xs">Haz clic en cualquier talla disponible arriba para empezar.</p>
            </div>
            @error('cart')
                <p class="text-xs text-rose-600 text-center">{{ $message }}</p>
            @enderror
        @endif
    </flux:card>

</div>
