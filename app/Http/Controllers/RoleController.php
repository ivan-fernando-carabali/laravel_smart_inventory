<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * Listar todos los roles con filtros y orden
     */
    public function index(Request $request)
    {
        $query = Role::query();

        if ($request->has('name')) {
            $query->where('name', 'LIKE', "%{$request->name}%");
        }

        $sortBy = $request->get('sort_by', 'id');
        $sortDir = $request->get('sort_dir', 'asc');
        $query->orderBy($sortBy, $sortDir);

        $roles = $request->boolean('paginate', false)
            ? $query->paginate($request->get('per_page', 10))
            : $query->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Lista de roles obtenida correctamente',
            'data'    => $roles
        ]);
    }

    /**
     * Crear un nuevo rol
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100|unique:roles,name',
            'description' => 'nullable|string|max:255',
        ]);

        $role = Role::create($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Rol creado correctamente',
            'data'    => $role
        ], 201);
    }

    /**
     * Mostrar los detalles de un rol
     */
    public function show($id)
    {
        $role = Role::with('users')->findOrFail($id);

        return response()->json([
            'status'  => 'success',
            'message' => 'Detalle del rol obtenido correctamente',
            'data'    => $role
        ]);
    }

    /**
     * Actualizar un rol existente
     */
    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $validated = $request->validate([
            'name'        => 'sometimes|string|max:100|unique:roles,name,' . $role->id,
            'description' => 'sometimes|string|max:255',
        ]);

        $role->update($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Rol actualizado correctamente',
            'data'    => $role
        ]);
    }

    /**
     * Eliminar un rol
     */
    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Rol eliminado correctamente'
        ]);
    }
}
