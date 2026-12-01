<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('viviendas', function (Blueprint $table) {
            // UUID como ID principal
            $table->uuid('id')->primary();
            
            $table->string('codigo_vivienda', 50);
            $table->string('sector', 120);
            
            // Propietario(s) - puede ser texto o JSON si quieres múltiples
            $table->string('propietario', 255);
            
            $table->unsignedSmallInteger('numero_familias')->default(1);
            
            // Etiqueta de color para clasificación visual
            $table->string('etiqueta', 20)->default('gris');
            
            // Rutas de imágenes (máximo 5, se valida en el modelo)
            if (DB::getDriverName() === 'pgsql') {
                $table->jsonb('images_path')->nullable();
            } else {
                $table->json('images_path')->nullable();
            }
            
            // Token único para URL pública y QR
            $table->uuid('qr_token')->unique();
            
            // Avance total calculado (puedes recalcularlo cuando cambien las obras)
            $table->decimal('avance_total', 5, 2)->default(0);
            
            // Auditoría
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Índices
            $table->index('codigo_vivienda');
            $table->index('sector');
            $table->index('etiqueta');
            $table->index('user_id');
        });

        // Para PostgreSQL: índice único parcial que permite reutilizar códigos borrados
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('
                CREATE UNIQUE INDEX viviendas_codigo_vivienda_unique
                ON viviendas (codigo_vivienda)
                WHERE deleted_at IS NULL
            ');
            
            // Constraint para validar rango de avance_total
            DB::statement('
                ALTER TABLE viviendas
                ADD CONSTRAINT viviendas_avance_total_check
                CHECK (avance_total BETWEEN 0 AND 100)
            ');
            
            // Constraint para validar numero_familias
            DB::statement('
                ALTER TABLE viviendas
                ADD CONSTRAINT viviendas_numero_familias_check
                CHECK (numero_familias > 0)
            ');
            
            // Constraint para validar etiqueta
            DB::statement('
                ALTER TABLE viviendas
                ADD CONSTRAINT viviendas_etiqueta_check
                CHECK (etiqueta IN (\'verde\', \'amarillo\', \'rojo\', \'gris\', \'negro\', \'azul\'))
            ');
            
            // Constraint para validar máximo 5 imágenes
            DB::statement('
                ALTER TABLE viviendas
                ADD CONSTRAINT viviendas_images_path_max_5_check
                CHECK (
                    images_path IS NULL 
                    OR jsonb_array_length(images_path) <= 5
                )
            ');
        } else {
            // Para MySQL/SQLite: unique normal
            Schema::table('viviendas', function (Blueprint $table) {
                $table->unique('codigo_vivienda');
            });
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('DROP INDEX IF EXISTS viviendas_codigo_vivienda_unique');
        }
        
        Schema::dropIfExists('viviendas');
    }
};