<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categoria_actividades', function (Blueprint $table) {
            $table->id();
            
            $table->string('nombre_categoria', 150);
            
            // Auditoría: quién creó la categoría
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Índices para optimización
            $table->index('nombre_categoria');
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categoria_actividades');
    }
};