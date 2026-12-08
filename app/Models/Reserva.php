<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $table = 'reserva';
protected $primaryKey = 'idReserva';

protected $fillable = ['idUsr', 'isbn', 'estado', 'fechaNotificacion'];

public function usuario()
{
    return $this->belongsTo(Usuario::class, 'idUsr', 'idUsr');
}

public function libro()
{
    return $this->belongsTo(Libro::class, 'isbn', 'isbn');
}
}
