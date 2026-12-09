<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bitacora extends Model
{
    protected $table = 'bitacora';
protected $primaryKey = 'idBitacora';

protected $fillable = [
    'idUsr', 'accion', 'modelo', 'registro_id',
    'valores_anteriores', 'valores_nuevos', 'ip',
];

protected $casts = [
    'valores_anteriores' => 'array',
    'valores_nuevos'     => 'array',
];

public function usuario()
{
    return $this->belongsTo(Usuario::class, 'idUsr', 'idUsr');
}


}
