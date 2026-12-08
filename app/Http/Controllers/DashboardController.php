<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prestamo;
use App\Models\Usuario;
use App\Models\Libro;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
{
    // 1) Préstamos por mes (últimos 12 meses)
    $prestamosPorMes = Prestamo::selectRaw("DATE_FORMAT(fechaPrestamo, '%Y-%m') as mes, COUNT(*) as total")
        ->where('fechaPrestamo', '>=', now()->subMonths(11)->startOfMonth())
        ->groupBy('mes')
        ->orderBy('mes')
        ->get();

    // 2) Top 5 libros más prestados
    $librosMasPrestados = Prestamo::select('idLibro', DB::raw('COUNT(*) as total'))
        ->with('libro:isbn,titulo,autor')
        ->groupBy('idLibro')
        ->orderByDesc('total')
        ->limit(5)
        ->get();

    // 3) Top 5 usuarios con más multas (pendientes)
    $usuariosConMasMultas = Prestamo::select('idUsuario',
            DB::raw('COUNT(*) as multas'),
            DB::raw('SUM(multa) as monto'))
        ->where('multa', '>', 0)
        ->with('usuario:idUsr,nombreUsr,apellidoP,correoUsr')
        ->groupBy('idUsuario')
        ->orderByDesc('monto')
        ->limit(5)
        ->get();

    // 4) Totales para las tarjetas
    $totales = [
        'usuarios'         => Usuario::count(),
        'librosDisponibles'=> (int) Libro::sum('cantidad'),
        'prestamosActivos' => Prestamo::where('devuelto', 0)->count(),
        'conMulta'         => Prestamo::where('multa', '>', 0)->count(),
    ];

    return response()->json([
        'estatus' => 1,
        'data'    => compact('totales', 'prestamosPorMes', 'librosMasPrestados', 'usuariosConMasMultas'),
    ]);
}
}
