<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $products = Product::latest('id')
        //     ->with([
        //         'variants' => fn ($query) => $query->with('size')->orderBy('size_id'),
        //     ])
        //     ->paginate();

        // return $products;

        return view('admin.products.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sizes = Size::ordered()->get();

        return view('admin.products.create', compact('sizes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // 1. Validamos los datos
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable',
            'base_price' => 'required|numeric|min:0',

            // Validar el array principal
            'variants' => 'required|array|min:1',
            // Validar que cada elemento sea un array
            'variants.*' => 'required|array', //Aplica sobre cada elemento individual que viene dentro del array
            // Validar las propiedades de cada elemento
            'variants.*.size_id' => 'required|integer|distinct|exists:sizes,id',
            'variants.*.stock' => 'required|integer|min:0',

        ]);

        // $request->boolean() maneja el "on" o el vacío automáticamente sin errores
        $data['is_active'] = $request->boolean('is_active');

        // 2. Generar el código del producto
        // Obtener el último ID registrado para calcular el siguiente consecutivo
        $nextId = (Product::max('id') ?? 0) + 1;
        // Formatea el entero llenando con ceros a la izquierda hasta 7 dígitos
        $data['sku'] = 'PROD-' . str_pad($nextId, 7, '0', STR_PAD_LEFT); // Genera: PROD-0000001


        // 3. Separar las variantes de los datos del producto
        $variants = $data['variants'];
        unset($data['variants']);

        @dump($data, $variants);

        // 4. Guardar el producto y sus variantes
        DB::transaction(function () use ($data, $variants) {

            $product = Product::create($data);

            foreach ($variants as $variant) {

                $product->variants()->create([
                    'size_id' => $variant['size_id'],
                    'stock' => $variant['stock'],
                ]);
            }
        });

        session()->flash('swal', [
            'icon' => 'success',
            'title' => '¡Producto Creado!',
            'text' => 'El producto se ha creado con exito',
        ]);

        return redirect()->route('admin.products.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $sizes = Size::ordered()->get();

        // Obtener las variantes existentes del producto
        // y organizarlas usando el ID de la talla como clave
        $variantsBySize = $product->variants()->get()->keyBy('size_id');

        // return $variantsBySize;

        return view('admin.products.edit', compact('product', 'sizes', 'variantsBySize'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable',
            'base_price' => 'required|numeric|min:0',

            // Validar el array principal 
            'variants' => 'required|array|min:1',
            // Validar que cada elemento sea un array
            'variants.*' => 'required|array', //Aplica sobre cada elemento individual que viene dentro del array
            // Validar las propiedades de cada elemento
            'variants.*.size_id' => 'required|integer|distinct|exists:sizes,id',
            'variants.*.stock' => 'required|integer|min:0',
        ]);

        // $request->boolean() maneja el "on" o el vacío automáticamente sin errores
        $data['is_active'] = $request->boolean('is_active');

        // 3. Separar las variantes de los datos del producto
        $variants = $data['variants'];
        unset($data['variants']);

        DB::transaction(function () use ($data, $variants, $product) {

            // Actualizar los datos del producto
            $product->update($data);

            // Actualizar o crear las variantes
            foreach ($variants as $variant) {
                $product->variants()->updateOrCreate(
                    ['size_id' => $variant['size_id']],
                    ['stock' => $variant['stock']],
                );
            }
        });

        session()->flash('swal', [
            'icon' => 'success',
            'title' => '¡Producto Actualizado!',
            'text' => 'El producto se ha actualizado con exito',
        ]);

        return redirect()->route('admin.products.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        session()->flash('swal', [
            'icon' => 'success',
            'title' => '¡Producto Eliminado!',
            'text' => 'El producto se ha eliminado con exito',
        ]);

        return redirect()->route('admin.products.index');
    }
}
