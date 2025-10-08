<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    /**
     * Listar todos los almacenes con filtros opcionales
     */
    public function index(Request $request)
    {
        $query = Warehouse::query();

        if ($request->has('name')) {
            $query->where('name', 'LIKE', "%{$request->name}%");
        }

        if ($request->has('location')) {
            $query->where('location', 'LIKE', "%{$request->location}%");
        }

        $sortBy = $request->get('sort_by', 'id');
        $sortDir = $request->get('sort_dir', 'asc');
        $query->orderBy($sortBy, $sortDir);

        $warehouses = $request->boolean('paginate', false)
            ? $query->paginate($request->get('per_page', 10))
            : $query->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Lista de almacenes obtenida correctamente',
            'data'    => $warehouses
        ]);
    }

    /**
     * Crear un nuevo almacén
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'location' => 'nullable|string|max:255',
        ]);

        $warehouse = Warehouse::create($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Almacén creado correctamente',
            'data'    => $warehouse
        ], 201);
    }

    /**
     * Mostrar detalles de un almacén
     */
    public function show($id)
    {
        $warehouse = Warehouse::with('inventories.product')->findOrFail($id);

        return response()->json([
            'status'  => 'success',
            'message' => 'Detalles del almacén obtenidos correctamente',
            'data'    => $warehouse
        ]);
    }

    /**
     * Actualizar un almacén
     */
    public function update(Request $request, $id)
    {
        $warehouse = Warehouse::findOrFail($id);

        $validated = $request->validate([
            'name'     => 'sometimes|string|max:100',
            'location' => 'sometimes|string|max:255',
        ]);

        $warehouse->update($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Almacén actualizado correctamente',
            'data'    => $warehouse
        ]);
    }

    /**
     * Eliminar un almacén
     */
    public function destroy($id)
    {
        $warehouse = Warehouse::findOrFail($id);
        $warehouse->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Almacén eliminado correctamente'
        ]);
    }
}
