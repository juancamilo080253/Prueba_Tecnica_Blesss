<x-layouts::admin :title="$title ?? 'Clientes'">

    {{-- Migajas --}}
    <div class="flex justify-between items-center mb-4">

        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Home</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Clientes</flux:breadcrumbs.item>
        </flux:breadcrumbs>

    </div>

    <div>
        <!-- Header principal -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-2">
            <div>
                <flux:heading size="xl" level="1">Clientes</flux:heading>
                <flux:subheading>Gestiona los datos de contacto y la información de tus clientes.</flux:subheading>
            </div>
            <div class="flex items-center gap-3">
                <flux:button href="{{ route('admin.customers.create') }}" variant="primary" icon="plus">
                    Nuevo Cliente
                </flux:button>
            </div>
        </div>

        <!-- Barra de Búsqueda y Filtros -->
        <flux:card class="mb-6 p-4 flex flex-col sm:flex-row gap-4 justify-between items-center">
            <!-- Input de Búsqueda con indicador de atajo de teclado -->
            <div class="w-full sm:w-96 relative">
                <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass"
                    placeholder="Buscar cliente por nombre o documento..." kbd="⌘K" clearable />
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

        <!-- Tabla Principal Optimizada -->

        <flux:table>

            <flux:table.columns>
                <flux:table.column>Nombre / Razón Social</flux:table.column>
                <flux:table.column>Correo</flux:table.column>
                <flux:table.column>Fecha de registro</flux:table.column>
                <flux:table.column width="100" class="text-right">Acciones</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>

                @forelse ($customers as $customer)
                    <flux:table.row :key="$customer->id">
                        <!-- Cliente: Combina Avatar + Nombre + Documento (Mejor UX/UI) -->
                        <flux:table.cell>
                            <div class="flex items-center gap-3">
                                <!-- Avatar con iniciales -->
                                <div>
                                    <flux:avatar circle name="{{ $customer->name }}" color="auto" />
                                </div>
                                <div class="flex flex-col">
                                    <span class="font-medium text-slate-800 text-sm">
                                        {{ $customer->name }}
                                    </span>
                                    <span class="text-xs text-slate-400 font-mono">
                                        Doc: {{ $customer->document_number }}
                                    </span>
                                </div>
                            </div>
                        </flux:table.cell>

                        <!-- Correo -->
                        <flux:table.cell>
                            <span class="truncate max-w-xs">{{ $customer->email }}</span>
                        </flux:table.cell>

                        {{-- Fecha de registro del cliente --}}
                        <flux:table.cell>
                            {{ $customer->created_at->format('j M Y g:i A') }}
                        </flux:table.cell>

                        <!-- Menú Dropdown para limpiar la tabla (UX limpia) -->
                        <flux:table.cell class="text-right">

                            <flux:dropdown>

                                <flux:button variant="subtle" size="sm" icon="ellipsis-horizontal"
                                    inset="top bottom" />

                                <flux:menu>
                                    <flux:menu.item href="{{ route('admin.customers.edit', $customer) }}"
                                        icon="pencil-square">
                                        Editar
                                    </flux:menu.item>

                                    <flux:menu.separator />

                                    <form class="delete-form" action="{{ route('admin.customers.destroy', $customer) }}"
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
                        <flux:table.cell colspan="4" class="py-12 text-center">
                            <div class="flex flex-col items-center justify-center text-slate-400">
                                <flux:icon.users class="w-10 h-10 mb-2 opacity-40" />
                                <p class="text-sm font-medium text-slate-600">No hay clientes que mostrar</p>
                                <p class="text-xs text-slate-400">Intenta ajustar tu búsqueda o registra uno nuevo.
                                </p>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse

            </flux:table.rows>

        </flux:table>

    </div>

    <!-- Paginación integrada -->
    @if ($customers->hasPages())
        <div class="mt-4"">
            {{ $customers->links() }}
        </div>
    @endif

    @push('js')
        <script>
            document.querySelectorAll('.delete-form').forEach(form => {
                form.addEventListener('submit', (e) => {
                    e.preventDefault();

                    Swal.fire({
                        title: "¿Estás Seguro?",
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
                });
            });
        </script>
    @endpush

</x-layouts::admin>
