<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('tipo_usuario')->where('idTipoUsr', 1)->update(['nombreTipo' => 'Bibliotecario']);
        DB::table('tipo_usuario')->where('idTipoUsr', 2)->update(['nombreTipo' => 'Usuario']);
        DB::table('tipo_usuario')->where('idTipoUsr', 3)->update(['nombreTipo' => 'Lector']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('tipo_usuario')->where('idTipoUsr', 1)->update(['nombreTipo' => 'Administrador']);
        DB::table('tipo_usuario')->where('idTipoUsr', 2)->update(['nombreTipo' => 'Registrado']);
        DB::table('tipo_usuario')->where('idTipoUsr', 3)->update(['nombreTipo' => 'No registrado']);
    }
};
