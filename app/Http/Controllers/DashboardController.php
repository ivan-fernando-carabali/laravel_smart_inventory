<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Output;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;



class DashboardController extends Controller
{
    public function summary()
    {
        $currentMonth = Carbon::now()->month;
        $previousMonth = Carbon::now()->subMonth()->month;

        // Total de salidas del mes actual
        $totalSalidas = Output::whereMonth('created_at', $currentMonth)->sum('cantidad');

        // Total de salidas del mes anterior
        $salidasAnterior = Output::whereMonth('created_at', $previousMonth)->sum('cantidad');

        $variacionSalidas = $salidasAnterior > 0
            ? round((($totalSalidas - $salidasAnterior) / $salidasAnterior) * 100, 2)
            : 0;

        // Producto más vendido
        $productoTop = Output::select('producto_id', DB::raw('SUM(cantidad) as total'))
            ->whereMonth('created_at', $currentMonth)
            ->groupBy('producto_id')
            ->orderByDesc('total')
            ->first();

        $productoNombre = $productoTop ? Product::find($productoTop->producto_id)->nombre : 'N/A';

        // Total devoluciones (si tu tabla Output tiene un tipo)
        $totalDevoluciones = Output::where('tipo', 'devolucion')
            ->whereMonth('created_at', $currentMonth)
            ->sum('cantidad');

        $devolucionesAnterior = Output::where('tipo', 'devolucion')
            ->whereMonth('created_at', $previousMonth)
            ->sum('cantidad');

        $variacionDevoluciones = $devolucionesAnterior > 0
            ? round((($totalDevoluciones - $devolucionesAnterior) / $devolucionesAnterior) * 100, 2)
            : 0;

        return response()->json([
            'totalSalidas' => $totalSalidas,
            'variacionSalidas' => $variacionSalidas,
            'totalDevoluciones' => $totalDevoluciones,
            'variacionDevoluciones' => $variacionDevoluciones,
            'productoTop' => [
                'nombre' => $productoNombre,
                'cantidad' => $productoTop ? $productoTop->total : 0
            ],
            'comparativa' => $variacionSalidas,
            'mesActual' => Carbon::now()->translatedFormat('F'),
            'mesAnterior' => Carbon::now()->subMonth()->translatedFormat('F')
        ]);
    }
}
