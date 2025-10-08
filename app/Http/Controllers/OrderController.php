<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Listar todas las órdenes con filtros dinámicos
     */
    public function index(Request $request)
    {
        $query = Order::with(['user', 'products']);

        // 🔍 Filtros opcionales
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->has('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->has('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // ↕️ Orden y paginación
        $query->orderBy($request->get('sort_by', 'id'), $request->get('sort_dir', 'desc'));

        $orders = $request->boolean('paginate', false)
            ? $query->paginate($request->get('per_page', 10))
            : $query->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Órdenes obtenidas correctamente',
            'data'    => $orders
        ]);
    }

    /**
     * Crear una nueva orden
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'     => 'required|exists:users,id',
            'products'    => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity'   => 'required|numeric|min:1',
            'status'      => 'nullable|string|in:pending,approved,rejected,completed',
            'notes'       => 'nullable|string|max:255',
        ]);

        return DB::transaction(function () use ($validated) {
            $order = Order::create([
                'user_id' => $validated['user_id'],
                'status'  => $validated['status'] ?? 'pending',
                'notes'   => $validated['notes'] ?? null,
            ]);

            // Asociar productos con cantidades
            foreach ($validated['products'] as $item) {
                $order->products()->attach($item['product_id'], [
                    'quantity' => $item['quantity'],
                ]);
            }

            return response()->json([
                'status'  => 'success',
                'message' => 'Orden creada exitosamente',
                'data'    => $order->load('products')
            ], 201);
        });
    }

    /**
     * Mostrar una orden específica
     */
    public function show($id)
    {
        $order = Order::with(['user', 'products'])->findOrFail($id);

        return response()->json([
            'status'  => 'success',
            'message' => 'Detalles de la orden obtenidos correctamente',
            'data'    => $order
        ]);
    }

    /**
     * Actualizar una orden (estado o productos)
     */
    public function update(Request $request, $id)
    {
        $order = Order::with('products')->findOrFail($id);

        $validated = $request->validate([
            'status'   => 'sometimes|string|in:pending,approved,rejected,completed',
            'notes'    => 'nullable|string|max:255',
            'products' => 'nullable|array|min:1',
            'products.*.product_id' => 'required_with:products|exists:products,id',
            'products.*.quantity'   => 'required_with:products|numeric|min:1',
        ]);

        return DB::transaction(function () use ($order, $validated) {
            $order->update([
                'status' => $validated['status'] ?? $order->status,
                'notes'  => $validated['notes'] ?? $order->notes,
            ]);

            // Si se enviaron nuevos productos, reemplazar los existentes
            if (!empty($validated['products'])) {
                $order->products()->detach();
                foreach ($validated['products'] as $item) {
                    $order->products()->attach($item['product_id'], [
                        'quantity' => $item['quantity'],
                    ]);
                }
            }

            // Si la orden pasa a "approved" o "completed", actualizar inventario
            if (in_array($order->status, ['approved', 'completed'])) {
                foreach ($order->products as $product) {
                    $inventory = Inventory::where('product_id', $product->id)->first();
                    if ($inventory && $inventory->stock >= $product->pivot->quantity) {
                        $inventory->stock -= $product->pivot->quantity;
                        $inventory->save();
                    }
                }
            }

            return response()->json([
                'status'  => 'success',
                'message' => 'Orden actualizada correctamente',
                'data'    => $order->load('products')
            ]);
        });
    }

    /**
     * Eliminar una orden
     */
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->products()->detach();
        $order->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Orden eliminada correctamente'
        ]);
    }
}
