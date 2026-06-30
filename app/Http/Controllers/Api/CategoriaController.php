<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoriaController extends Controller
{
    // GET /api/categorias — Listar todas
    public function index()
    {
        $categorias = Categoria::all();

        return response()->json([
            'success' => true,
            'data'    => $categorias,
            'total'   => $categorias->count(),
        ], 200);
    }

    // POST /api/categorias — Crear nueva
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:150',
            'slug'   => 'nullable|string|unique:categorias,slug',
        ]);

        // Si no mandan slug, se genera automáticamente del nombre
        $data['slug'] = $data['slug'] ?? Str::slug($data['nombre']);

        $categoria = Categoria::create($data);

        return response()->json([
            'success' => true,
            'mensaje' => 'Categoría creada correctamente',
            'data'    => $categoria,
        ], 201);
    }

    // GET /api/categorias/{id} — Mostrar una
    public function show(Categoria $categoria)
    {
        return response()->json([
            'success' => true,
            'data'    => $categoria,
        ], 200);
    }

    // PUT/PATCH /api/categorias/{id} — Actualizar
    public function update(Request $request, Categoria $categoria)
    {
        $data = $request->validate([
            'nombre' => 'sometimes|string|max:150',
            'slug'   => 'sometimes|string|unique:categorias,slug,' . $categoria->id,
        ]);

        // Regenerar slug si cambia el nombre y no mandan slug
        if (isset($data['nombre']) && !isset($data['slug'])) {
            $data['slug'] = Str::slug($data['nombre']);
        }

        $categoria->update($data);

        return response()->json([
            'success' => true,
            'mensaje' => 'Categoría actualizada correctamente',
            'data'    => $categoria,
        ], 200);
    }

    // DELETE /api/categorias/{id} — Eliminar
    public function destroy(Categoria $categoria)
    {
        $categoria->delete();

        return response()->json([
            'success' => true,
            'mensaje' => 'Categoría eliminada correctamente',
        ], 200);
    }
}