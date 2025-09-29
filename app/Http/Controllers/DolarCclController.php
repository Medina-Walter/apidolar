<?php

namespace App\Http\Controllers;

use App\Models\DolarCcl;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class DolarCclController extends Controller
{
    public function promedioMensual(int $month): JsonResponse
    {
        $year = date('Y');

        $promedioCompra = DolarCcl::whereYear('fecha', $year)
            ->whereMonth('fecha', $month)
            ->avg('compra');

        $promedioVenta = DolarCcl::whereYear('fecha', $year)
            ->whereMonth('fecha', $month)
            ->avg('venta');

        $mesNombre = Carbon::createFromDate($year, $month, 1)
            ->locale('es')
            ->isoFormat('MMMM');

        return response()->json([
            'mes' => ucfirst($mesNombre),
            'promedio_compra' => round($promedioCompra, 2),
            'promedio_venta' => round($promedioVenta, 2),
        ]);
    }
}

