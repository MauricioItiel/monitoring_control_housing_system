<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agregar campos de intervención a la tabla viviendas
     */
    public function up(): void
    {
        Schema::table('viviendas', function (Blueprint $table) {
            // Indicador de si la vivienda está siendo intervenida
            $table->boolean('en_intervencion')
                ->default(false)
                ->after('avance_total')
                ->comment('Indica si la vivienda está siendo intervenida');

            // Grupo de intervención (texto libre para flexibilidad)
            $table->string('grupo_intervencion', 100)
                ->nullable()
                ->after('en_intervencion')
                ->comment('Grupo o programa de intervención asignado');
        });

        // Índices para optimización de consultas en dashboard y filtros
        Schema::table('viviendas', function (Blueprint $table) {
            $table->index('en_intervencion', 'idx_viviendas_en_intervencion');
            $table->index('grupo_intervencion', 'idx_viviendas_grupo_intervencion');
            
            // Índice compuesto para consultas combinadas (dashboard)
            $table->index(['en_intervencion', 'grupo_intervencion'], 'idx_viviendas_intervencion_compuesto');
        });
    }

    /**
     * Revertir los cambios
     */
    public function down(): void
    {
        Schema::table('viviendas', function (Blueprint $table) {
            $table->dropIndex('idx_viviendas_intervencion_compuesto');
            $table->dropIndex('idx_viviendas_grupo_intervencion');
            $table->dropIndex('idx_viviendas_en_intervencion');
            
            $table->dropColumn(['en_intervencion', 'grupo_intervencion']);
        });
    }
};