<?

namespace App\Http\Controllers;

use App\Models\DolarOficial;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class DolarOficialController extends Controller
{
    public function promedioMensual(int $month): JsonResponse
    {
        $year = date('Y'); // Año actual automáticamente

        $promedioCompra = DolarOficial::whereYear('fecha', $year)
            ->whereMonth('fecha', $month)
            ->avg('compra');

        $promedioVenta = DolarOficial::whereYear('fecha', $year)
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

