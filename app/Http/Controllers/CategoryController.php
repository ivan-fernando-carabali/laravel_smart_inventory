<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CategoryController extends Controller
{
    /**
     * Listar todas las categorías (con filtros, orden y paginación opcional)
     */
    public function index(Request $request)
    {
        $query = Category::query();

        // 🔍 Filtro por nombre
        if ($request->has('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        // ↕️ Ordenar resultados
        $sortBy = $request->get('sort_by', 'id');
        $sortDir = $request->get('sort_dir', 'desc');
        $query->orderBy($sortBy, $sortDir);

        // 📄 Paginación opcional
        if ($request->boolean('paginate', false)) {
            $perPage = $request->get('per_page', 10);
            $categories = $query->paginate($perPage);
        } else {
            $categories = $query->get();
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Categories retrieved successfully',
            'data'    => $categories
        ]);
    }

    /**
     * Crear una nueva categoría
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:100|unique:categories,name',
                'description' => 'nullable|string|max:255',
            ]);

            $category = Category::create($validated);

            return response()->json([
                'status'  => 'success',
                'message' => 'Category created successfully',
                'data'    => $category
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validation failed',
                'errors'  => $e->errors()
            ], 422);
        }
    }

    /**
     * Mostrar una categoría específica
     */
    public function show($id)
    {
        $category = Category::with('products')->findOrFail($id);

        return response()->json([
            'status'  => 'success',
            'message' => 'Category details retrieved',
            'data'    => $category
        ]);
    }

    /**
     * Actualizar una categoría
     */
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        try {
            $validated = $request->validate([
                'name' => 'sometimes|string|max:100|unique:categories,name,' . $id,
                'description' => 'nullable|string|max:255',
            ]);

            $category->update($validated);

            return response()->json([
                'status'  => 'success',
                'message' => 'Category updated successfully',
                'data'    => $category
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validation failed',
                'errors'  => $e->errors()
            ], 422);
        }
    }

    /**
     * Eliminar una categoría
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Category deleted successfully'
        ]);
    }
}
