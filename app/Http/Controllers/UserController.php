<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Listar todos los usuarios con filtros y roles
     */
    public function index(Request $request)
    {
        $query = User::with('role');

        // 🔍 Filtros dinámicos
        if ($request->has('name')) {
            $query->where('name', 'LIKE', "%{$request->name}%");
        }

        if ($request->has('email')) {
            $query->where('email', 'LIKE', "%{$request->email}%");
        }

        if ($request->has('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        // ↕️ Orden y paginación
        $sortBy = $request->get('sort_by', 'id');
        $sortDir = $request->get('sort_dir', 'asc');
        $query->orderBy($sortBy, $sortDir);

        $users = $request->boolean('paginate', false)
            ? $query->paginate($request->get('per_page', 10))
            : $query->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Lista de usuarios obtenida correctamente',
            'data'    => $users
        ]);
    }

    /**
     * Crear un nuevo usuario
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:6',
            'role_id'  => 'required|exists:roles,id',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Usuario creado correctamente',
            'data'    => $user->load('role')
        ], 201);
    }

    /**
     * Mostrar un usuario específico
     */
    public function show($id)
    {
        $user = User::with('role')->findOrFail($id);

        return response()->json([
            'status'  => 'success',
            'message' => 'Detalle del usuario obtenido correctamente',
            'data'    => $user
        ]);
    }

    /**
     * Actualizar información de un usuario
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'     => 'sometimes|string|max:100',
            'email'    => 'sometimes|email|max:150|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'role_id'  => 'sometimes|exists:roles,id',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Usuario actualizado correctamente',
            'data'    => $user->load('role')
        ]);
    }

    /**
     * Eliminar un usuario
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Usuario eliminado correctamente'
        ]);
    }

    /**
     * Cambiar contraseña de un usuario
     */
    public function changePassword(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Contraseña actualizada correctamente',
        ]);
    }
}
