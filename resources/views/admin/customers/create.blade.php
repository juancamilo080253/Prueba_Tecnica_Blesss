<x-layouts::admin :title="$title ?? 'Crear Cliente'">

    {{-- Migajas --}}
    <div class="flex justify-between items-center mb-4">
        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Home</flux:breadcrumbs.item>
            <flux:breadcrumbs.item href="{{ route('admin.customers.index') }}">Clientes</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Nuevo Cliente</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </div>

    <div>
        <!-- Header principal -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-2">
            <div>
                <flux:heading size="xl" level="1">Nuevo Cliente</flux:heading>
                <flux:subheading>Ingresa los datos para registrar un nuevo cliente en el sistema.</flux:subheading>
            </div>
            <div class="flex items-center gap-3">
                <flux:button href="{{ route('admin.customers.index') }}" variant="subtle" icon="arrow-left">
                    Volver a la lista
                </flux:button>
            </div>
        </div>

        <!-- Formulario Principal -->
        <form action="{{ route('admin.customers.store') }}" method="POST">
            @csrf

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
                            <!-- Tipo de documento -->
                            <div>
                                <flux:select label="Tipo de Documento" name="document_type" :value="old('document_type')"
                                    placeholder="Selecciona el tipo de documento" icon="user" required >
                                    @foreach ($type_document as $type)
                                        <flux:select.option value="{{ $type->value }}" :selected="$type == old('$type')" >
                                            {{$type->label()}}
                                        </flux:select.option>
                                    @endforeach

                                </flux:select>
                            </div>

                            <!-- Nombre / Razón Social -->
                            <div>
                                <flux:input label="Nombre completo / Razón Social" name="name" :value="old('name')"
                                    placeholder="Ej. Juan Pérez o Empresa S.A.S." icon="user" required />
                            </div>

                            <!-- Número de Documento -->
                            <div>
                                <flux:input label="Número de Documento" name="document_number"
                                    :value="old('document_number')" placeholder="Ej. 123456789" icon="identification"
                                    required />
                            </div>

                            <!-- Teléfono -->
                            <div>
                                <flux:input label="Teléfono / Celular" name="phone" :value="old('phone')"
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
                            <flux:input label="Correo Electrónico" type="email" name="email" :value="old('email')"
                                placeholder="cliente@ejemplo.com" icon="envelope" required />

                            <!-- Dirección -->
                            <flux:input label="Dirección de Residencia" name="address" :value="old('address')"
                                placeholder="Ej. Calle 123 #45-67, Edificio A" icon="map-pin" />
                        </div>
                    </flux:card>
                </div>

                <!-- Columna Lateral: Acciones / Resumen -->
                <div class="space-y-6">
                    <flux:card class="space-y-4">
                        <flux:heading size="lg">Guardar Registro</flux:heading>
                        <flux:text class="text-xs text-slate-500">
                            Asegúrate de revisar todos los campos requeridos antes de guardar.
                        </flux:text>

                        <flux:separator variant="subtle" />

                        <div class="flex flex-col gap-3">
                            <flux:button type="submit" variant="primary" icon="check" class="w-full">
                                Registrar Cliente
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
