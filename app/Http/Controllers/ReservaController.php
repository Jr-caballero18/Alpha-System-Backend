<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reserva;
use App\Models\Libro;
use App\Models\Prestamo;
use Illuminate\Support\Facades\Validator;

class ReservaController extends Controller
{
    // Usuario: reservar un libro no disponible
public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'isbn' => 'required|exists:libro,isbn',
    ]);
    if ($validator->fails()) {
        return response()->json(['estatus' => 0, 'mensaje' => $validator->errors()], 422);
    }

    $idUsr = $request->user()->idUsr;
    $libro = Libro::find($request->isbn);

    if ($libro->cantidad > 0) {
        return response()->json(['estatus' => 0, 'mensaje' => 'El libro está disponible, no necesita reserva.'], 422);
    }

    $yaReservado = Reserva::where('idUsr', $idUsr)->where('isbn', $libro->isbn)
        ->whereIn('estado', ['pendiente', 'disponible'])->exists();
    if ($yaReservado) {
        return response()->json(['estatus' => 0, 'mensaje' => 'Ya tienes una reserva activa de este libro.'], 422);
    }

    $loTiene = Prestamo::where('idUsuario', $idUsr)->where('idLibro', $libro->isbn)
        ->where('devuelto', 0)->exists();
    if ($loTiene) {
        return response()->json(['estatus' => 0, 'mensaje' => 'Ya tienes este libro en préstamo.'], 422);
    }

    $reserva = Reserva::create(['idUsr' => $idUsr, 'isbn' => $libro->isbn]);

    return response()->json(['estatus' => 1, 'mensaje' => 'Reserva registrada. Te avisaremos cuando se devuelva.', 'data' => $reserva]);
}

// Usuario: sus reservas (las "disponible" son sus avisos)
public function misReservas(Request $request)
{
    $data = Reserva::with('libro:isbn,titulo,fotoUsr')
        ->where('idUsr', $request->user()->idUsr)
        ->orderByDesc('created_at')->get();

    return response()->json(['estatus' => 1, 'data' => $data]);
}

// Usuario: cancelar su propia reserva
public function cancelar(Request $request, $id)
{
    $reserva = Reserva::where('idReserva', $id)
        ->where('idUsr', $request->user()->idUsr)
        ->whereIn('estado', ['pendiente', 'disponible'])->first();

    if (!$reserva) {
        return response()->json(['estatus' => 0, 'mensaje' => 'Reserva no encontrada.'], 404);
    }

    $reserva->update(['estado' => 'cancelada']);
    return response()->json(['estatus' => 1, 'mensaje' => 'Reserva cancelada.']);
}

// Bibliotecario: todas las reservas
public function index()
{
    $data = Reserva::with(['usuario:idUsr,nombreUsr,apellidoP,correoUsr', 'libro:isbn,titulo'])
        ->orderByDesc('created_at')->get();

    return response()->json(['estatus' => 1, 'data' => $data]);
}
}
