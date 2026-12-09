<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bitacora;

class BitacoraController extends Controller
{
    public function index(Request $request)
{
    $query = Bitacora::with('usuario:idUsr,nombreUsr,apellidoP,correoUsr')
        ->orderByDesc('created_at');

    if ($request->filled('modelo')) {
        $query->where('modelo', $request->modelo);
    }
    if ($request->filled('accion')) {
        $query->where('accion', $request->accion);
    }

    return response()->json(['estatus' => 1, 'data' => $query->limit(500)->get()]);
}
}
