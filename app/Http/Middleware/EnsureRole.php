<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
{
    $usuario = $request->user();

    if (!$usuario || !in_array((int) $usuario->idTipoUsr, array_map('intval', $roles), true)) {
        return response()->json([
            'estatus' => 0,
            'mensaje' => 'No tienes permiso para realizar esta acción',
        ], 403);
    }

    return $next($request);
}
}
