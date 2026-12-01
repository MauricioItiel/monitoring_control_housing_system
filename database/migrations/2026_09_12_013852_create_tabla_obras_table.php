<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tabla_obras', function (Blueprint $table) {
            $table->id();
            
            // Relación con vivienda (UUID)
            $table->uuid('id_vivienda');
            $table->foreign('id_vivienda')
                ->references('id')
                ->on('viviendas')
                ->cascadeOnDelete();
            
            // Relación con categoría
            $table->foreignId('id_categoria')
                ->constrained('categoria_actividades')
                ->cascadeOnDelete();
            
            // Relación con actividad
            $table->foreignId('id_actividad')
                ->constrained('listado_actividades')
                ->cascadeOnDelete();
            
            // Estatus con valores específicos
            $table->string('estatus', 20)->default('por_iniciar');
            
            // Porcentaje de avance (0-100)
            $table->decimal('porcentaje_avance', 5, 2)->nullable();
            
            // Observaciones en sitio
            $table->text('observacion')->nullable();
            
            // Orden de aparición (opcional, útil para ordenar)
            $table->unsignedInteger('orden')->default(0);
            
            // Auditoría
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Índices
            $table->index(['id_vivienda', 'orden']);
            $table->index(['id_categoria', 'id_actividad']);
            $table->index('estatus');
            $table->index('user_id');
        });

        // Constraints específicos de PostgreSQL
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('
                ALTER TABLE tabla_obras
                ADD CONSTRAINT tabla_obras_estatus_check
                CHECK (estatus IN (\'por_iniciar\', \'en_desarrollo\', \'culminado\', \'n_a\'))
            ');
            
            DB::statement('
                ALTER TABLE tabla_obras
                ADD CONSTRAINT tabla_obras_porcentaje_avance_check
                CHECK (porcentaje_avance IS NULL OR porcentaje_avance BETWEEN 0 AND 100)
            ');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tabla_obras');
    }
};