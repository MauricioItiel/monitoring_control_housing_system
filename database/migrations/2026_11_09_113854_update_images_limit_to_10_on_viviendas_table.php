<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Actualizar el límite máximo de imágenes por vivienda de 5 a 10.
     * 
     * Esta migración modifica el constraint de PostgreSQL que valida
     * la longitud del array JSON en la columna images_path.
     * 
     * ⚠️ IMPORTANTE: Sin este cambio, la base de datos rechazará
     * cualquier intento de guardar más de 5 imágenes, aunque el
     * código PHP (modelos y componentes Livewire) lo permita.
     */
    public function up(): void
    {
        // Verificar que la tabla exista antes de modificarla
        if (!Schema::hasTable('viviendas')) {
            Log::warning('[Migración] Tabla viviendas no existe. Saltando actualización de límite de imágenes.');
            return;
        }

        // Los constraints específicos solo existen en PostgreSQL
        if (DB::getDriverName() === 'pgsql') {
            // 1. Eliminar el constraint anterior (límite de 5 imágenes)
            // Se usa IF EXISTS para evitar errores si ya fue eliminado manualmente
            DB::statement('
                ALTER TABLE viviendas
                DROP CONSTRAINT IF EXISTS viviendas_images_path_max_5_check
            ');

            // 2. Crear el nuevo constraint (límite de 10 imágenes)
            DB::statement('
                ALTER TABLE viviendas
                ADD CONSTRAINT viviendas_images_path_max_10_check
                CHECK (
                    images_path IS NULL 
                    OR jsonb_array_length(images_path) <= 10
                )
            ');

            Log::info('[Migración] Límite de imágenes actualizado de 5 a 10 en tabla viviendas.');
        } else {
            // En MySQL/SQLite no existe el constraint, solo se registra el log
            Log::info('[Migración] Driver ' . DB::getDriverName() . ' detectado. No hay constraint de imágenes que modificar.');
        }
    }

    /**
     * Revertir los cambios (volver al límite de 5 imágenes).
     * 
     * ⚠️ PRECAUCIÓN: Si existen viviendas con más de 5 imágenes,
     * el rollback fallará porque el constraint no se podrá crear.
     * Se recomienda verificar antes de hacer rollback.
     */
    public function down(): void
    {
        if (!Schema::hasTable('viviendas')) {
            return;
        }

        if (DB::getDriverName() === 'pgsql') {
            // Verificar si hay viviendas que excedan el límite antiguo (5)
            $viviendasExcedidas = DB::select("
                SELECT id, codigo_vivienda, jsonb_array_length(images_path) as total_imagenes
                FROM viviendas
                WHERE images_path IS NOT NULL 
                AND jsonb_array_length(images_path) > 5
                AND deleted_at IS NULL
            ");

            if (count($viviendasExcedidas) > 0) {
                $codigos = implode(', ', array_map(fn($v) => $v->codigo_vivienda, $viviendasExcedidas));
                
                Log::error('[Migración ROLLBACK] No se puede revertir el límite a 5 porque las siguientes viviendas tienen más de 5 imágenes: ' . $codigos);
                
                throw new \Exception(
                    'No se puede revertir el límite de imágenes a 5. ' .
                    'Las siguientes viviendas exceden el límite: ' . $codigos . '. ' .
                    'Elimina las imágenes excedentes antes de hacer rollback.'
                );
            }

            // 1. Eliminar el constraint nuevo (límite de 10)
            DB::statement('
                ALTER TABLE viviendas
                DROP CONSTRAINT IF EXISTS viviendas_images_path_max_10_check
            ');

            // 2. Restaurar el constraint original (límite de 5)
            DB::statement('
                ALTER TABLE viviendas
                ADD CONSTRAINT viviendas_images_path_max_5_check
                CHECK (
                    images_path IS NULL 
                    OR jsonb_array_length(images_path) <= 5
                )
            ');

            Log::info('[Migración ROLLBACK] Límite de imágenes restaurado a 5 en tabla viviendas.');
        }
    }
};