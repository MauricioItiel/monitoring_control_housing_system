<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fichas_tecnicas_viviendas', function (Blueprint $table) {
            $table->id();
            
            $table->string('codigo_ficha', 50)->unique();
            
            $table->uuid('id_vivienda');
            $table->foreign('id_vivienda')
                ->references('id')
                ->on('viviendas')
                ->cascadeOnDelete();
            
            $table->date('fecha_generacion');
            
            // Snapshot completo de los datos en el momento de generación
            $table->json('datos_snapshot');
            
            // Hash SHA256 para validar autenticidad
            $table->string('hash_validacion', 64);
            
            // Token único para URL pública
            $table->uuid('qr_token')->unique();
            
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['id_vivienda', 'fecha_generacion']);
            $table->index('codigo_ficha');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fichas_tecnicas_viviendas');
    }
};