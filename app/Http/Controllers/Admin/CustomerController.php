<?php

namespace App\Http\Controllers\admin;

use App\Enums\DocumentType;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $customers = Customer::latest('id')->paginate();
        return view('admin.customers.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $type_document = DocumentType::cases(); // Obtener todos los casos del enum DocumentType
        return view('admin.customers.create', compact('type_document'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {      
        $data = $request->validate([
            'document_type' => ['required', new Enum(DocumentType::class)],
            'document_number' => 'required|numeric|unique:customers,document_number',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'string|max:255',
        ]);

        Customer::create($data);

        $this->toast('¡Cliente creado!', 'El cliente ha sido creado correctamente.', 'success');

        return redirect()->route('admin.customers.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'document_number' => 'required|numeric|unique:customers,document_number,' . $customer->id,
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email,' . $customer->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        $customer->update($data);

        $this->toast('¡Cliente actualizado!', 'El cliente ha sido actualizado correctamente.', 'success');

        return redirect()->route('admin.customers.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();

        $this->toast('¡Cliente eliminado!', 'El cliente se ha eliminado correctamente.', 'success');

        return redirect()->route('admin.customers.index');

    }
}
