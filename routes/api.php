<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    PaisController,
    EstadoController,
    MunicipioController,
    CiudadController,
    TipoUsuarioController,
    EstadoUsuarioController,
    UsuarioController,
    EstadoLibroController,
    GeneroController,
    LibroController,
    PrestamoController,
    ReservaController,
    DashboardController,
    BitacoraController,
};
use App\Http\Controllers\GeminiController;
use App\Http\Controllers\api\SinopsisController;
use App\Http\Controllers\Api\LibroInfoController;
use App\Http\Controllers\api\LibroRecomendacionController;
use App\Http\Middleware\EnsureRecoClientId;
use App\Http\Controllers\Api\BibliotecaController;




//  PUBLICAS

Route::post('/login', [AuthController::class, 'login']);

// Registro de cuenta nueva.
// cuando no haya un bibliotecario autenticado, para que nadie se registre como rol 1
Route::post('/usuarios', [UsuarioController::class, 'store']);

// El historial exige sesión.
Route::middleware([EnsureRecoClientId::class])->group(function () {
    Route::post('/libros/recomendar', [LibroRecomendacionController::class, 'recomendar']);
    Route::post('/libros/by-isbns',   [LibroRecomendacionController::class, 'byIsbns']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/libros/recomendar/historial',    [LibroRecomendacionController::class, 'historial']);
        Route::delete('/libros/recomendar/historial', [LibroRecomendacionController::class, 'limpiarHistorial']);
    });
});

// Catálogo de libros (solo lectura). /libros/titulos antes que /libros/{isbn}.
Route::get('/libros/titulos', [LibroController::class, 'indexTitles']);
Route::get('/libros',         [LibroController::class, 'index']);
Route::get('/libros/{isbn}',  [LibroController::class, 'show']);

// Informacion externa de libros
Route::get('/libro/info',          [LibroInfoController::class, 'obtenerInfo']);
Route::get('/libro/info-completo', [LibroInfoController::class, 'infoCompleto']);

// Catologos auxiliares: solo lectura publica (formularios de registro/filtros)
Route::get('/paises',         [PaisController::class, 'index']);
Route::get('/paises/{id}',    [PaisController::class, 'show']);
Route::get('/estados',        [EstadoController::class, 'index']);
Route::get('/estados/{id}',   [EstadoController::class, 'show']);
Route::get('/municipios',     [MunicipioController::class, 'index']);
Route::get('/municipios/{id}', [MunicipioController::class, 'show']);
Route::get('/ciudades',       [CiudadController::class, 'index']);
Route::get('/ciudades/{id}',  [CiudadController::class, 'show']);
Route::get('/generos',        [GeneroController::class, 'index']);
Route::get('/generos/{id}',   [GeneroController::class, 'show']);
Route::get('/estados-usuario', [EstadoUsuarioController::class, 'index']);
Route::get('/tipos-usuario',  [TipoUsuarioController::class, 'index']);
Route::get('/estados-libro',  [EstadoLibroController::class, 'index']);

// Bibliotecas: lectura pública
Route::prefix('bibliotecas')->group(function () {
    Route::get('/', [BibliotecaController::class, 'index']);
    Route::get('/{id}', [BibliotecaController::class, 'show'])->whereNumber('id');
    Route::get('/slug/{slug}', [BibliotecaController::class, 'showBySlug']);
});

// CON SESIÓN

Route::middleware('auth:sanctum')->group(function () {

    
    // SOLO BIBLIOTECARIO (role:1)
    // Va primero para que /usuarios/nombres no lo capture /usuarios/{id}
    
    Route::middleware('role:1')->group(function () {

        // Usuarios
        Route::get('/usuarios/nombres', [UsuarioController::class, 'indexNames']);
        Route::get('/usuarios',         [UsuarioController::class, 'index']);
        Route::delete('/usuarios',      [UsuarioController::class, 'destroy']);
        Route::put('/usuario/{id}/reactivar', [AuthController::class, 'reactivarCuenta'])->whereNumber('id');

        // Libros (escritura)
        Route::put('/libros/restaurar',        [LibroController::class, 'restaurarLibro']);
        Route::put('/libros/eliminar-virtual', [LibroController::class, 'eliminarVirtualmente']);
        Route::post('/libros',                 [LibroController::class, 'store']);
        Route::put('/libros/{isbn}',           [LibroController::class, 'update']);
        Route::delete('/libros',               [LibroController::class, 'destroy']);

        // Prestamos y multas. /prestamos/metrics antes de /prestamos/{id}
        Route::get('/prestamos/metrics',     [UsuarioController::class, 'metrics']);
        Route::get('/dashboard', [DashboardController::class, 'index']);
        Route::get('/bitacora', [BitacoraController::class, 'index']);
        Route::get('/prestamos',             [PrestamoController::class, 'index']);
        Route::post('/prestamos',            [PrestamoController::class, 'store']);
        Route::put('/prestamos',             [PrestamoController::class, 'update']);
        Route::delete('/prestamos',          [PrestamoController::class, 'destroy']);
        Route::get('/prestamos/{id}',        [PrestamoController::class, 'show']);
        Route::put('/prestamo/{id}/pagar-multa', [PrestamoController::class, 'pagarMulta']);
        Route::get('/reservas', [ReservaController::class, 'index']);

        // Catalogos auxiliares (escritura)
        Route::post('/paises',          [PaisController::class, 'store']);
        Route::put('/paises/{id}',      [PaisController::class, 'update']);
        Route::delete('/paises/{id}',   [PaisController::class, 'destroy']);

        Route::post('/estados',         [EstadoController::class, 'store']);
        Route::put('/estados/{id}',     [EstadoController::class, 'update']);
        Route::delete('/estados/{id}',  [EstadoController::class, 'destroy']);

        Route::post('/municipios',        [MunicipioController::class, 'store']);
        Route::put('/municipios/{id}',    [MunicipioController::class, 'update']);
        Route::delete('/municipios/{id}', [MunicipioController::class, 'destroy']);

        Route::post('/ciudades',        [CiudadController::class, 'store']);
        Route::put('/ciudades/{id}',    [CiudadController::class, 'update']);
        Route::delete('/ciudades/{id}', [CiudadController::class, 'destroy']);

        Route::post('/generos',         [GeneroController::class, 'store']);
        Route::put('/generos/{id}',     [GeneroController::class, 'update']);
        Route::delete('/generos/{id}',  [GeneroController::class, 'destroy']);

        Route::post('/estados-usuario',        [EstadoUsuarioController::class, 'store']);
        Route::put('/estados-usuario/{id}',    [EstadoUsuarioController::class, 'update']);
        Route::delete('/estados-usuario/{id}', [EstadoUsuarioController::class, 'destroy']);

        Route::post('/tipos-usuario',        [TipoUsuarioController::class, 'store']);
        Route::put('/tipos-usuario/{id}',    [TipoUsuarioController::class, 'update']);
        Route::delete('/tipos-usuario/{id}', [TipoUsuarioController::class, 'destroy']);

        Route::post('/estados-libro',        [EstadoLibroController::class, 'store']);
        Route::put('/estados-libro/{id}',    [EstadoLibroController::class, 'update']);
        Route::delete('/estados-libro/{id}', [EstadoLibroController::class, 'destroy']);

        // Bibliotecas (escritura, logo e icono incluidos)
        Route::prefix('bibliotecas')->group(function () {
            Route::post('/', [BibliotecaController::class, 'store']);
            Route::put('/{id}', [BibliotecaController::class, 'update'])->whereNumber('id');
            Route::delete('/{id}', [BibliotecaController::class, 'destroy'])->whereNumber('id');
            Route::put('/{id}/tema', [BibliotecaController::class, 'updateTema'])->whereNumber('id');
            Route::post('/{id}/logo', [BibliotecaController::class, 'uploadLogo'])->whereNumber('id');
            Route::post('/{id}/icon', [BibliotecaController::class, 'uploadIcon'])->whereNumber('id');
        });
    });

    
    //  CUALQUIER ROL CON SESION (1, 2 y 3)
    
    Route::post('/logout', [AuthController::class, 'logout']);

    // Perfil propio.
    Route::get('/usuarios/correo/{correo}', [UsuarioController::class, 'getByCorreo']);
    Route::get('/usuarios/{id}',            [UsuarioController::class, 'show']);
    Route::put('/usuarios/{id}',            [UsuarioController::class, 'update']);

    // Prestamos del usuario autenticado (metodo nuevo en PrestamoController)
    Route::get('/mis-prestamos', [PrestamoController::class, 'misPrestamos']);
    Route::middleware('role:1,2')->group(function () {
    Route::post('/reservas', [ReservaController::class, 'store']);
    Route::get('/mis-reservas', [ReservaController::class, 'misReservas']);
    Route::put('/reservas/{id}/cancelar', [ReservaController::class, 'cancelar'])->whereNumber('id');
});

    // IA: cada llamada consume cuota, por eso exigen sesión
    Route::post('/gemini-sinopsis',  [GeminiController::class, 'generarSinopsis']);
    Route::post('/generar-sinopsis', [SinopsisController::class, 'generar']);
});