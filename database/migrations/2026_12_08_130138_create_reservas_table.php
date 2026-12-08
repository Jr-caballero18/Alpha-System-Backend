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
        Schema::create('reserva', function (Blueprint $table) {
    $table->id('idReserva');
    $table->unsignedBigInteger('idUsr');
    $table->string('isbn');
    $table->enum('estado', ['pendiente', 'disponible', 'completada', 'cancelada'])->default('pendiente');
    $table->timestamp('fechaNotificacion')->nullable();
    $table->timestamps();

    $table->foreign('idUsr')->references('idUsr')->on('usuario');
    $table->foreign('isbn')->references('isbn')->on('libro');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reserva');
    }
};
