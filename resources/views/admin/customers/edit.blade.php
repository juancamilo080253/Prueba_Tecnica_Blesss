<x-layouts::admin :title="$title ?? 'Editar Cliente'">

    {{-- Migajas --}}
    <div class="flex justify-between items-center mb-4">
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Home</flux:breadcrumbs.item>
            <flux:breadcrumbs.item href="{{ route('admin.customers.index') }}">Clientes</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Editar Cliente</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </div>

    <div>
        <!-- Header principal -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-2">
            <div>
                <flux:heading size="xl" level="1">Editar Cliente: {{ $customer->name }}</flux:heading>
                <flux:subheading>Actualiza la información del cliente registrado en el sistema.</flux:subheading>
            </div>
            <div class="flex items-center gap-3">
                <flux:button href="{{ route('admin.customers.index') }}" variant="subtle" icon="arrow-left">
                    Volver a la lista
                </flux:button>
            </div>
        </div>

        <!-- Formulario Principal -->
        <form action="{{ route('admin.customers.update', $customer) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Columna Principal: Información General -->
                <div class="lg:col-span-2 space-y-6">
                    <flux:card class="space-y-6">
                        <div>
                            <flux:heading size="lg">Información Personal</flux:heading>
                            <flux:subheading>Datos de identificación del cliente.</flux:subheading>
                        </div>

                        <flux:separator variant="subtle" />

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Nombre / Razón Social -->
                            <div class="sm:col-span-2">
                                <flux:input label="Nombre completo / Razón Social" name="name" 
                                    :value="old('name', $customer->name)"
                                    placeholder="Ej. Juan Pérez o Empresa S.A.S." icon="user" required />
                            </div>

                            <!-- Número de Documento -->
                            <div>
                                <flux:input label="Número de Documento" name="document_number"
                                    :value="old('document_number', $customer->document_number)" 
                                    placeholder="Ej. 123456789" icon="identification" required />
                            </div>

                            <!-- Teléfono -->
                            <div>
                                <flux:input label="Teléfono / Celular" name="phone" 
                                    :value="old('phone', $customer->phone)"
                                    placeholder="Ej. +57 300 123 4567" icon="phone" />
                            </div>
                        </div>
                    </flux:card>

                    <flux:card class="space-y-6">
                        <div>
                            <flux:heading size="lg">Ubicación y Contacto</flux:heading>
                            <flux:subheading>Información relevante para envíos y notificaciones.</flux:subheading>
                        </div>

                        <flux:separator variant="subtle" />

                        <div class="space-y-4">
                            <!-- Correo Electrónico -->
                            <flux:input label="Correo Electrónico" type="email" name="email" 
                                :value="old('email', $customer->email)"
                                placeholder="cliente@ejemplo.com" icon="envelope" required />

                            <!-- Dirección -->
                            <flux:input label="Dirección de Residencia" name="address" 
                                :value="old('address', $customer->address)"
                                placeholder="Ej. Calle 123 #45-67, Edificio A" icon="map-pin" />
                        </div>
                    </flux:card>
                </div>

                <!-- Columna Lateral: Acciones / Resumen -->
                <div class="space-y-6">
                    <flux:card class="space-y-4">
                        <flux:heading size="lg">Actualizar Registro</flux:heading>
                        <flux:text class="text-xs text-slate-500">
                            Revisa las modificaciones aplicadas antes de guardar los cambios.
                        </flux:text>

                        <flux:separator variant="subtle" />

                        <div class="flex flex-col gap-3">
                            <flux:button type="submit" variant="primary" icon="check" class="w-full">
                                Guardar Cambios
                            </flux:button>

                            <flux:button href="{{ route('admin.customers.index') }}" variant="ghost" class="w-full">
                                Cancelar
                            </flux:button>
                        </div>
                    </flux:card>
                </div>

            </div>
        </form>
    </div>

</x-layouts::admin>