<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Listar todos los proveedores con filtros y orden
     */
    public function index(Request $request)
    {
        $query = Supplier::query();

        // 🔍 Filtros
        if ($request->has('name')) {
            $query->where('name', 'LIKE', "%{$request->name}%");
        }

        if ($request->has('email')) {
            $query->where('email', 'LIKE', "%{$request->email}%");
        }

        if ($request->has('phone')) {
            $query->where('phone', 'LIKE', "%{$request->phone}%");
        }

        // ↕️ Orden
        $sortBy = $request->get('sort_by', 'id');
        $sortDir = $request->get('sort_dir', 'asc');
        $query->orderBy($sortBy, $sortDir);

        // 📄 Paginación opcional
        $suppliers = $request->boolean('paginate', false)
            ? $query->paginate($request->get('per_page', 10))
            : $query->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Lista de proveedores obtenida correctamente',
            'data'    => $suppliers
        ]);
    }

    /**
     * Crear un nuevo proveedor
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:150',
            'email'    => 'nullable|email|max:150|unique:suppliers,email',
            'phone'    => 'nullable|string|max:50',
            'address'  => 'nullable|string|max:255',
            'contact'  => 'nullable|string|max:100',
        ]);

        $supplier = Supplier::create($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Proveedor creado correctamente',
            'data'    => $supplier
        ], 201);
    }

    /**
     * Mostrar detalles de un proveedor
     */
    public function show($id)
    {
        $supplier = Supplier::with('products')->findOrFail($id);

        return response()->json([
            'status'  => 'success',
            'message' => 'Detalles del proveedor obtenidos correctamente',
            'data'    => $supplier
        ]);
    }

    /**
     * Actualizar un proveedor existente
     */
    public function update(Request $request, $id)
    {
        $supplier = Supplier::findOrFail($id);

        $validated = $request->validate([
            'name'     => 'sometimes|string|max:150',
            'email'    => 'sometimes|email|max:150|unique:suppliers,email,' . $supplier->id,
            'phone'    => 'sometimes|string|max:50',
            'address'  => 'sometimes|string|max:255',
            'contact'  => 'sometimes|string|max:100',
        ]);

        $supplier->update($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Proveedor actualizado correctamente',
            'data'    => $supplier
        ]);
    }

    /**
     * Eliminar un proveedor
     */
    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Proveedor eliminado correctamente'
        ]);
    }
}
