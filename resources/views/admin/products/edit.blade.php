<x-layouts::admin :title="$title ?? 'Crear Producto'">

    {{-- Migajas --}}
    <div class="flex justify-between items-center mb-4">
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Home</flux:breadcrumbs.item>
            <flux:breadcrumbs.item href="{{ route('admin.products.index') }}">Productos</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Nuevo Producto</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </div>

    <div>
        <!-- Header principal -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-2">
            <div>
                <flux:heading size="xl" level="1">Nuevo Producto</flux:heading>
                <flux:subheading>Registra las especificaciones, precio y tallas disponibles del ítem.</flux:subheading>
            </div>
            <div class="flex items-center gap-3">
                <flux:button href="{{ route('admin.products.index') }}" variant="subtle" icon="arrow-left">
                    Volver a la lista
                </flux:button>
            </div>
        </div>

        <!-- Formulario Principal -->
        <form action="{{ route('admin.products.update', $product) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Columna Principal: Información General y Tallas -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Card 1: Detalles del Producto -->
                    <flux:card class="space-y-6">
                        <div>
                            <flux:heading size="lg">Detalles del Producto</flux:heading>
                            <flux:subheading>Información básica e identificación comercial.</flux:subheading>
                        </div>

                        <flux:separator variant="subtle" />

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                            <!-- Nombre del Producto -->
                            <div>
                                <flux:input label="Nombre del Producto" name="name" :value="old('name', $product->name )"
                                    placeholder="Ej. Camiseta Algodón Premium" icon="tag" required />
                            </div>

                            <!-- Precio Base -->
                            <div>
                                <flux:input label="Precio Base (COP)" type="number" step="1" min="0"
                                    name="base_price" :value="old('base_price', $product->base_price )" placeholder="Ej. 50000"
                                    icon="currency-dollar" required />
                            </div>

                            <!-- Descripción -->
                            <div class="sm:col-span-2">
                                <flux:textarea label="Descripción (Opcional)" name="description" rows="3"
                                    placeholder="Detalles sobre materiales, horma o características del producto...">
                                    {{ old('description', $product->description) }}</flux:textarea>
                            </div>
                        </div>
                    </flux:card>

                    <!-- Card 2: Selección Múltiple de Tallas e Inventario Inicial -->
                    <flux:card class="space-y-6">
                        <div>
                            <flux:heading size="lg">Tallas y Stock Inicial</flux:heading>
                            <flux:subheading>Selecciona las tallas disponibles y asigna las cantidades en inventario.
                            </flux:subheading>
                        </div>

                        <flux:separator variant="subtle" />

                        <!-- Grilla de Tallas -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach ($sizes as $size)
                                <div class="p-2 bg-slate-50 rounded-xl border border-slate-200/80 flex items-center justify-between gap-3">
                                    <div>
                                        <flux:badge variant="neutral" class="font-bold text-sm">
                                            {{ $size->name }}
                                        </flux:badge>
                                    </div>

                                    <input type="hidden" name="variants[{{$loop->index}}][size_id]" value="{{$size->id}}">

                                    <div class="w-28">
                                        
                                        <flux:input type="number" name="variants[{{ $loop->index }}][stock]"
                                            :value="old('variants.' . $loop->index . '.stock',
                                            $variantsBySize->get($size->id)?-> stock ?? 0)" placeholder="Stock" size="sm"
                                            min="0" step="1" required />
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <flux:text class="text-xs text-slate-500">
                            * Ingresa una cantidad mayor a 0 en las tallas que desees habilitar para este producto.
                        </flux:text>
                    </flux:card>

                </div>

                <!-- Columna Lateral: Estado y Acciones -->
                <div class="space-y-6">
                    <flux:card class="space-y-4">
                        <flux:heading size="lg">Publicación y Estado</flux:heading>

                        <flux:separator variant="subtle" />

                        <!-- Interruptor de Estado (is_active) -->
                        <div class="flex items-center justify-between py-1">
                            <div class="space-y-0.5">
                                <flux:label>Estado Visible</flux:label>
                                <flux:text class="text-xs text-slate-500">Habilitar este producto para ventas.
                                </flux:text>
                            </div>
                            <flux:switch name="is_active" :checked="old('is_active', $product->is_active)" />
                        </div>

                        <flux:separator variant="subtle" />

                        <div class="flex flex-col gap-3">
                            <flux:button type="submit" variant="primary" icon="check" class="w-full">
                                Guardar cambios
                            </flux:button>

                            <flux:button href="{{ route('admin.products.index') }}" variant="ghost" class="w-full">
                                Cancelar
                            </flux:button>
                        </div>
                    </flux:card>
                </div>

            </div>
        </form>
    </div>

</x-layouts::admin>
