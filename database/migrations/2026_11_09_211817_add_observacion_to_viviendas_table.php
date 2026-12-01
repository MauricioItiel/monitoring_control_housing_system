<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agregar campo observacion a la tabla viviendas.
     * 
     * Campo de texto libre para notas generales sobre la vivienda:
     * condiciones especiales, observaciones de campo, instrucciones,
     * restricciones de acceso, etc.
     */
    public function up(): void
    {
        Schema::table('viviendas', function (Blueprint $table) {
            $table->text('observacion')
                ->nullable()
                ->after('grupo_intervencion')
                ->comment('Observaciones generales sobre la vivienda (texto libre)');
        });
    }

    /**
     * Revertir los cambios.
     */
    public function down(): void
    {
        Schema::table('viviendas', function (Blueprint $table) {
            $table->dropColumn('observacion');
        });
    }
};