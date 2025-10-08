<?php

namespace App\Http\Controllers;

use App\Models\Entry;
use App\Models\Product;
use App\Models\Inventory;
use App\Models\User;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EntryController extends Controller
{
    /**
     * 📄 Listar todas las entradas
     */
    public function index()
    {
        $entries = Entry::with(['product.category', 'user', 'supplier'])->get();

        $mapped = $entries->map(function ($entry) {
            return [
                'id'           => $entry->id,
                'producto'     => $entry->product->name ?? 'Producto desconocido',
                'categoria'    => $entry->product->category->name ?? 'Sin categoría',
                'usuario'      => $entry->user->name ?? 'Desconocido',
                'proveedor'    => $entry->supplier->name ?? 'Desconocido',
                'fecha'        => $entry->created_at ? $entry->created_at->format('d/m/Y') : null,
                'lote'         => $entry->lot ?? '',
                'cantidad'     => $entry->quantity . ' ' . ($entry->unit ?? ''),
                'inventory_id' => $entry->inventory_id,
            ];
        });

        return response()->json([
            'message' => 'Listado de entradas',
            'data' => $mapped
        ]);
    }

    /**
     * ➕ Crear nueva entrada
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'   => 'required|exists:products,id',
            'quantity'     => 'required|integer|min:1',
            'unit'         => 'nullable|string|max:20',
            'lot'          => 'nullable|string|max:50',
            'supplier_id'  => 'required|exists:suppliers,id',
            'user_id'      => 'required|exists:users,id',
            'inventory_id' => 'required|exists:inventories,id',
        ]);

        return DB::transaction(function () use ($validated) {
            $entry = Entry::create($validated);

            // Aumentar stock del inventario
            $inventory = Inventory::findOrFail($validated['inventory_id']);
            $inventory->stock += $validated['quantity'];
            $inventory->save();

            return response()->json([
                'message' => 'Entrada creada exitosamente',
                'data' => $entry->load(['product', 'supplier', 'user'])
            ], 201);
        });
    }

    /**
     * 🔍 Mostrar una entrada
     */
    public function show($id)
    {
        $entry = Entry::with(['product.category', 'supplier', 'user'])->findOrFail($id);

        return response()->json([
            'message' => 'Detalles de la entrada',
            'data' => [
                'id'         => $entry->id,
                'producto'   => $entry->product->name ?? 'Producto desconocido',
                'categoria'  => $entry->product->category->name ?? 'Sin categoría',
                'proveedor'  => $entry->supplier->name ?? 'Desconocido',
                'usuario'    => $entry->user->name ?? 'Desconocido',
                'fecha'      => $entry->created_at ? $entry->created_at->format('d/m/Y') : null,
                'lote'       => $entry->lot ?? '',
                'cantidad'   => $entry->quantity . ' ' . ($entry->unit ?? ''),
            ]
        ]);
    }

    /**
     * ✏️ Actualizar una entrada
     */
    public function update(Request $request, $id)
    {
        $entry = Entry::findOrFail($id);

        $validated = $request->validate([
            'product_id'   => 'sometimes|exists:products,id',
            'quantity'     => 'sometimes|integer|min:1',
            'unit'         => 'sometimes|string|max:20',
            'lot'          => 'sometimes|string|max:50',
            'supplier_id'  => 'sometimes|exists:suppliers,id',
            'user_id'      => 'sometimes|exists:users,id',
            'inventory_id' => 'sometimes|exists:inventories,id',
        ]);

        return DB::transaction(function () use ($entry, $validated) {
            // Ajuste de stock si cambia cantidad
            if (isset($validated['quantity']) && $validated['quantity'] != $entry->quantity) {
                $diff = $validated['quantity'] - $entry->quantity;
                $inventory = Inventory::findOrFail($entry->inventory_id);
                $inventory->stock += $diff;
                $inventory->save();
            }

            $entry->update($validated);

            return response()->json([
                'message' => 'Entrada actualizada exitosamente',
                'data' => $entry->load(['product', 'supplier', 'user'])
            ]);
        });
    }

    /**
     * 📊 Resumen de entradas (para dashboard)
     */
    public function summary()
    {
        $count = Entry::count();
        $total = Entry::sum('quantity');
        $last  = Entry::latest()->value('created_at');

        return response()->json([
            'total_entries'   => $count,
            'total_quantity'  => $total,
            'last_entry_date' => $last ? $last->format('Y-m-d H:i:s') : null,
        ]);
    }

    /**
     * 🗑️ Eliminar una entrada
     */
    public function destroy($id)
    {
        $entry = Entry::findOrFail($id);

        return DB::transaction(function () use ($entry) {
            $inventory = Inventory::findOrFail($entry->inventory_id);
            $inventory->stock -= $entry->quantity;
            $inventory->save();

            $entry->delete();

            return response()->json(['message' => 'Entrada eliminada exitosamente']);
        });
    }

    /**
     * 📦 Listas para selects (productos, usuarios, proveedores)
     */
    public function formData()
    {
        $productos = Product::select('id', 'name')->get();
        $usuarios  = User::select('id', 'name')->get();
        $proveedores = Supplier::select('id', 'name')->get();

        return response()->json([
            'productos'   => $productos,
            'usuarios'    => $usuarios,
            'proveedores' => $proveedores
        ]);
    }
}
