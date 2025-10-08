<?php

namespace App\Http\Controllers;

use App\Models\Output;
use App\Models\Product;
use App\Models\Inventory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OutputController extends Controller
{
    /**
     * 📄 Listar todas las salidas
     */
    public function index()
    {
        $outputs = Output::with(['product.category', 'user'])->get();

        $mapped = $outputs->map(function ($output) {
            return [
                'id'           => $output->id,
                'producto'     => $output->product->name ?? 'Producto desconocido',
                'categoria'    => $output->product->category->name ?? 'Sin categoría',
                'usuario'      => $output->user->name ?? 'Desconocido',
                'fecha'        => $output->created_at ? $output->created_at->format('d/m/Y') : null,
                'lote'         => $output->lot ?? '',
                'cantidad'     => $output->quantity . ' ' . ($output->unit ?? ''),
                'inventory_id' => $output->inventory_id,
            ];
        });

        return response()->json([
            'message' => 'Listado de salidas',
            'data' => $mapped
        ]);
    }

    /**
     * ➕ Crear nueva salida
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'   => 'required|exists:products,id',
            'quantity'     => 'required|integer|min:1',
            'unit'         => 'nullable|string|max:20',
            'lot'          => 'nullable|string|max:50',
            'user_id'      => 'required|exists:users,id',
            'inventory_id' => 'required|exists:inventories,id',
        ]);

        return DB::transaction(function () use ($validated) {
            $inventory = Inventory::findOrFail($validated['inventory_id']);

            if ($validated['quantity'] > $inventory->stock) {
                return response()->json([
                    'message' => 'No hay suficiente stock para esta salida.'
                ], 400);
            }

            $output = Output::create($validated);

            // Disminuir stock del inventario
            $inventory->stock -= $validated['quantity'];
            $inventory->save();

            return response()->json([
                'message' => 'Salida creada exitosamente',
                'data' => $output->load(['product', 'user'])
            ], 201);
        });
    }

    /**
     * 🔍 Mostrar una salida
     */
    public function show($id)
    {
        $output = Output::with(['product.category', 'user'])->findOrFail($id);

        return response()->json([
            'message' => 'Detalles de la salida',
            'data' => [
                'id'         => $output->id,
                'producto'   => $output->product->name ?? 'Producto desconocido',
                'categoria'  => $output->product->category->name ?? 'Sin categoría',
                'usuario'    => $output->user->name ?? 'Desconocido',
                'fecha'      => $output->created_at ? $output->created_at->format('d/m/Y') : null,
                'lote'       => $output->lot ?? '',
                'cantidad'   => $output->quantity . ' ' . ($output->unit ?? ''),
            ]
        ]);
    }

    /**
     * ✏️ Actualizar una salida
     */
    public function update(Request $request, $id)
    {
        $output = Output::findOrFail($id);

        $validated = $request->validate([
            'product_id'   => 'sometimes|exists:products,id',
            'quantity'     => 'sometimes|integer|min:1',
            'unit'         => 'sometimes|string|max:20',
            'lot'          => 'sometimes|string|max:50',
            'user_id'      => 'sometimes|exists:users,id',
            'inventory_id' => 'sometimes|exists:inventories,id',
        ]);

        return DB::transaction(function () use ($output, $validated) {
            $inventory = Inventory::findOrFail($output->inventory_id);

            if (isset($validated['quantity']) && $validated['quantity'] != $output->quantity) {
                $diff = $validated['quantity'] - $output->quantity;

                if ($diff > 0 && $diff > $inventory->stock) {
                    return response()->json([
                        'message' => 'No hay suficiente stock para aumentar la cantidad.'
                    ], 400);
                }

                $inventory->stock -= $diff;
                $inventory->save();
            }

            $output->update($validated);

            return response()->json([
                'message' => 'Salida actualizada exitosamente',
                'data' => $output->load(['product', 'user'])
            ]);
        });
    }

    /**
     * 📊 Resumen de salidas (para dashboard)
     */
    public function summary()
    {
        $count = Output::count();
        $total = Output::sum('quantity');
        $last  = Output::latest()->value('created_at');

        return response()->json([
            'total_outputs'   => $count,
            'total_quantity'  => $total,
            'last_output_date'=> $last ? $last->format('Y-m-d H:i:s') : null,
        ]);
    }

    /**
     * 🗑️ Eliminar una salida
     */
    public function destroy($id)
    {
        $output = Output::findOrFail($id);

        return DB::transaction(function () use ($output) {
            $inventory = Inventory::findOrFail($output->inventory_id);
            $inventory->stock += $output->quantity;
            $inventory->save();

            $output->delete();

            return response()->json(['message' => 'Salida eliminada exitosamente']);
        });
    }

    /**
     * 📦 Listas para selects (productos, usuarios)
     */
    public function formData()
    {
        $productos = Product::select('id', 'name')->get();
        $usuarios  = User::select('id', 'name')->get();

        return response()->json([
            'productos' => $productos,
            'usuarios'  => $usuarios
        ]);
    }
}
