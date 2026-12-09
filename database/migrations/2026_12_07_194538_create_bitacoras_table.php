<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('bitacora', function (Blueprint $table) {
    $table->id('idBitacora');
    $table->unsignedBigInteger('idUsr')->nullable()->index(); // quién
    $table->string('accion', 20);        // CREAR, EDITAR, ELIMINAR, RESTAURAR, DEVOLVER, COBRAR_MULTA
    $table->string('modelo', 30);        // Libro, Usuario, Prestamo
    $table->string('registro_id', 50);   // id afectado (texto porque el ISBN es texto)
    $table->json('valores_anteriores')->nullable();
    $table->json('valores_nuevos')->nullable();
    $table->string('ip', 45)->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
Schema::dropIfExists('bitacora');
Schema::dropIfExists('bitacoras');  
  }
};
