<?php

use Livewire\Component;
use App\Models\Customer;

new class extends Component {
    
    public $search;
    public $sort = 'id';
    public $direction = 'desc';

    public function with()
    {
        return [
            'customers' => Customer::where('name', 'like', "%{$this->search}%")
                ->orWhere('document_number', 'like', "%{$this->search}%")
                ->orderBy($this->sort, $this->direction)
                ->paginate(),
        ];
    }

    public function order($sort)
    {
        // Lo que tengo en la propiedad sort coincide con el nuevo sort que estoy recibiendo, entonces cambio la dirección de asc a desc o viceversa
        if ($this->sort == $sort) {
            if ($this->direction == 'desc') {
                $this->direction = 'asc';
            } else {
                $this->direction = 'desc';
            }
        } else {
            $this->sort = $sort;
            $this->direction = 'asc';
        }
    }
};
?>

<div>
    {{-- Always remember that you are absolutely unique. Just like everyone else. - Margaret Mead --}}

    <flux:card class="mb-6 p-4 flex flex-col sm:flex-row gap-4 justify-between items-center">
        <div class="w-full sm:w-96 relative">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass"
                placeholder="Buscar cliente por nombre o documento..." clearable />
        </div>
    </flux:card>

    <flux:table>

        <flux:table.columns>
            <flux:table.column wire:click="order('id')">Id
                <flux:icon name="chevron-up-down" class="size-4 mt-1" />
            </flux:table.column>
            <flux:table.column wire:click="order('name')">Nombre / Razón Social
                <flux:icon name="chevron-up-down" class="size-4 mt-1" />
            </flux:table.column>
            <flux:table.column wire:click="order('email')">Correo
                <flux:icon name="chevron-up-down" class="size-4 mt-1" />
            </flux:table.column>
            <flux:table.column wire:click="order('created_at')">Fecha de registro
                <flux:icon name="chevron-up-down" class="size-4 mt-1" />
            </flux:table.column>
            <flux:table.column width="100" class="text-right">Acciones</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>

            @forelse ($customers as $customer)
                <flux:table.row :key="$customer->id">

                    <flux:table.cell>
                        {{ $customer->id }}
                    </flux:table.cell>

                    <!-- Cliente: Combina Avatar + Nombre + Documento (Mejor UX/UI) -->
                    <flux:table.cell>
                        <div class="flex items-center gap-3">
                            <!-- Avatar con iniciales -->
                            <div>
                                <flux:avatar circle name="{{ $customer->name }}" color="auto" />
                            </div>
                            <div class="flex flex-col">
                                <span class="font-medium text-accent text-sm">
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
                            <p class="text-sm font-medium text-slate-400">No hay clientes que mostrar</p>
                            <p class="text-xs text-slate-400">Intenta ajustar tu búsqueda o registra uno nuevo.
                            </p>
                        </div>
                    </flux:table.cell>
                </flux:table.row>
            @endforelse

        </flux:table.rows>

    </flux:table>

    <!-- Paginación integrada -->
    @if ($customers->hasPages())
        <div class="mt-4"">
            {{ $customers->links() }}
        </div>
    @endif

</div>
