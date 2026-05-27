<?php

namespace App\Http\Controllers;
use App\Http\Resources\ProductoResource;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
public function index()
{
    return ProductoResource::collection(
        Producto::latest()->paginate(10)
    );
}

public function store(Request $request)
{
    $request->validate([

        'nombre' => 'required|string',
        'precio' => 'required|numeric',
        'descripcion' => 'nullable|string',

        'imagen' =>
        'nullable|image|mimes:jpg,png,webp,jpeg|max:2048',

    ]);

    $data = $request->except('imagen');

    if ($request->hasFile('imagen')) {

        $data['imagen'] =

        $request->file('imagen')
        ->store('productos', 'public');

    }

    $producto = Producto::create($data);

    return new ProductoResource($producto);
}

    public function show(string $id)
    {
        return response()->json(
            Producto::findOrFail($id)
        );
    }

    public function update(
        Request $request,
        string $id
    ) {
        $producto = Producto::findOrFail($id);

        $producto->update($request->all());

        return response()->json($producto);
    }

    public function destroy(string $id)
    {
        Producto::findOrFail($id)->delete();

        return response()->json(
            null,
            204
        );
    }
}