<?php

namespace App\Policies;

use App\Models\Usuario;
use Illuminate\Auth\Access\Response;

class UsuarioPolicy
{
 public function view(Usuario $actual, Usuario $objetivo): bool
{
    return (int) $actual->idTipoUsr === 1 || $actual->getKey() === $objetivo->getKey();
}

public function update(Usuario $actual, Usuario $objetivo): bool
{
    return (int) $actual->idTipoUsr === 1 || $actual->getKey() === $objetivo->getKey();
}

}
