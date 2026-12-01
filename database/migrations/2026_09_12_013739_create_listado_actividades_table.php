<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listado_actividades', function (Blueprint $table) {
            $table->id();
            
            // Relación con categoría
            $table->foreignId('id_categoria')
                ->constrained('categoria_actividades')
                ->cascadeOnDelete();
            
            $table->string('nombre_actividad', 255);
            
            // Auditoría
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Índices
            $table->index(['id_categoria', 'nombre_actividad']);
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listado_actividades');
    }
};