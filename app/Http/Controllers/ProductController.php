<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Listar todos los productos con filtros
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

        // 🔍 Filtros opcionales
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->has('search')) {
            $query->where('name', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('lote', 'LIKE', '%' . $request->search . '%');
        }

        if ($request->has('expiration_before')) {
            $query->whereDate('expiration_date', '<=', $request->expiration_before);
        }

        if ($request->has('expiration_after')) {
            $query->whereDate('expiration_date', '>=', $request->expiration_after);
        }

        // Ordenar
        $query->orderBy($request->get('sort_by', 'id'), $request->get('sort_dir', 'desc'));

        // Paginación opcional
        $products = $request->boolean('paginate', false)
            ? $query->paginate($request->get('per_page', 10))
            : $query->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Productos obtenidos correctamente',
            'data'    => $products
        ]);
    }

    /**
     * Crear un nuevo producto
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:150',
            'lote'             => 'required|string|max:100',
            'unit_measure'     => 'required|string|max:50',
            'expiration_date'  => 'nullable|date',
            'category_id'      => 'required|exists:categories,id',
        ]);

        $product = Product::create($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Producto creado exitosamente',
            'data'    => $product->load('category')
        ], 201);
    }

    /**
     * Mostrar un producto específico
     */
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);

        return response()->json([
            'status'  => 'success',
            'message' => 'Producto obtenido correctamente',
            'data'    => $product
        ]);
    }

    /**
     * Actualizar un producto
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name'             => 'sometimes|string|max:150',
            'lote'             => 'sometimes|string|max:100',
            'unit_measure'     => 'sometimes|string|max:50',
            'expiration_date'  => 'nullable|date',
            'category_id'      => 'sometimes|exists:categories,id',
        ]);

        $product->update($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Producto actualizado correctamente',
            'data'    => $product->load('category')
        ]);
    }

    /**
     * Eliminar un producto
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Producto eliminado correctamente'
        ]);
    }
}
