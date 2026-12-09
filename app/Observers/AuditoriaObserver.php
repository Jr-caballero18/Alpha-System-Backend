<?php

namespace App\Observers;

use App\Models\Bitacora;
use App\Models\Libro;
use App\Models\Prestamo;
use Illuminate\Database\Eloquent\Model;

class AuditoriaObserver
{
    private const LIBRO_ELIMINADO = 6;

    public function created(Model $m): void
    {
        $this->registrar('CREAR', $m, null, $this->limpiar($m, $m->getAttributes()));
    }

    public function updated(Model $m): void
    {
        // Campos que cambian solos y no son acciones de una persona
        $ignorar = ['updated_at', 'intentos_fallidos'];
        $cambios = $this->limpiar($m, collect($m->getChanges())->except($ignorar)->all());

        // Si cambió un campo oculto (contraseña), se registra sin su valor
        foreach ($m->getHidden() as $campo) {
            if (array_key_exists($campo, $m->getChanges())) {
                $cambios[$campo] = '(modificada)';
            }
        }

        if (empty($cambios)) {
            return;
        }

        $accion = 'EDITAR';

        if ($m instanceof Prestamo) {
            if (array_key_exists('multa', $cambios)
                && (float) $m->multa == 0 && (float) $m->getOriginal('multa') > 0) {
                $accion = 'COBRAR_MULTA';                     // pagarMulta()
            } elseif (array_key_exists('devuelto', $cambios) && $m->devuelto) {
                $accion = 'DEVOLVER';                         // devolución normal
            } elseif (array_keys($cambios) === ['multa']) {
                return;                                       // recálculo automático de calcularMulta()
            }
        }

        if ($m instanceof Libro) {
            if (array_key_exists('idEstadoLibro', $cambios) && (int) $m->idEstadoLibro === self::LIBRO_ELIMINADO) {
                $accion = 'ELIMINAR';                         // eliminarVirtualmente()
            } elseif (array_key_exists('idEstadoLibro', $cambios) && (int) $m->getOriginal('idEstadoLibro') === self::LIBRO_ELIMINADO) {
                $accion = 'RESTAURAR';                        // restaurarLibro()
            } elseif (empty(array_diff(array_keys($cambios), ['cantidad', 'idEstadoLibro']))) {
                return;                                       // stock que cambia por préstamos/devoluciones
            }
        }

        $anteriores = $this->limpiar($m, array_intersect_key($m->getOriginal(), $cambios));
        $this->registrar($accion, $m, $anteriores, $cambios);
    }

    public function deleted(Model $m): void
    {
        $this->registrar('ELIMINAR', $m, $this->limpiar($m, $m->getAttributes()), null);
    }

    private function registrar(string $accion, Model $m, ?array $antes, ?array $despues): void
    {
        Bitacora::create([
            'idUsr'              => auth('sanctum')->id(),   // quién (null = sistema o registro público)
            'accion'             => $accion,
            'modelo'             => class_basename($m),
            'registro_id'        => (string) $m->getKey(),
            'valores_anteriores' => $antes,
            'valores_nuevos'     => $despues,
            'ip'                 => request()->ip(),
        ]);
    }

    // Quita campos ocultos (contraseña) para que nunca lleguen a la bitácora
    private function limpiar(Model $m, array $datos): array
    {
        return array_diff_key($datos, array_flip($m->getHidden()));
    }
}