<x-layouts::admin :title="$title ?? 'Pedidos'">

    {{-- Migajas --}}
    <div class="flex justify-between items-center mb-4">
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Home</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Pedidos</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </div>

    <!-- Header principal -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-2">
        <div>
            <flux:heading size="xl" level="1">Gestión de Pedidos</flux:heading>
            <flux:subheading>Administra las órdenes de compra y el historial de ventas.</flux:subheading>
        </div>

        <div class="flex items-center gap-3">
            <flux:button href="{{ route('admin.orders.create') }}" variant="primary" icon="plus">
                Nuevo Pedido
            </flux:button>
        </div>
    </div>

    @livewire('admin.orders.index-orders-table')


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
