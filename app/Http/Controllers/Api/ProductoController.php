<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->user()->tokenCan('ver')) {
            return response()->json(['mensaje' => 'Sin permiso para ver'], 403);
        }

        return response()->json([
            'success' => true,
            'data'    => Producto::all(),
        ], 200);
    }

    public function store(Request $request)
    {
        if (!$request->user()->tokenCan('crear')) {
            return response()->json(['mensaje' => 'Sin permiso para crear'], 403);
        }

        $data = $request->validate([
            'nombre'      => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'precio'      => 'required|numeric|min:0',
            'stock'       => 'integer|min:0',
        ]);

        $producto = Producto::create($data);

        return response()->json([
            'success' => true,
            'mensaje' => 'Producto creado correctamente',
            'data'    => $producto,
        ], 201);
    }

    public function show(Request $request, Producto $producto)
    {
        if (!$request->user()->tokenCan('ver')) {
            return response()->json(['mensaje' => 'Sin permiso para ver'], 403);
        }

        return response()->json([
            'success' => true,
            'data'    => $producto,
        ], 200);
    }

    public function update(Request $request, Producto $producto)
    {
        if (!$request->user()->tokenCan('editar')) {
            return response()->json(['mensaje' => 'Sin permiso para editar'], 403);
        }

        $data = $request->validate([
            'nombre'      => 'sometimes|string|max:150',
            'descripcion' => 'sometimes|nullable|string',
            'precio'      => 'sometimes|numeric|min:0',
            'stock'       => 'sometimes|integer|min:0',
        ]);

        $producto->update($data);

        return response()->json([
            'success' => true,
            'mensaje' => 'Producto actualizado correctamente',
            'data'    => $producto,
        ], 200);
    }

    public function destroy(Request $request, Producto $producto)
    {
        if (!$request->user()->tokenCan('eliminar')) {
            return response()->json(['mensaje' => 'Sin permiso para eliminar'], 403);
        }

        $producto->delete();

        return response()->json([
            'success' => true,
            'mensaje' => 'Producto eliminado correctamente',
        ], 200);
    }
}