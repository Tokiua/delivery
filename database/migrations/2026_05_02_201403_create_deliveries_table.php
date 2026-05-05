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
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            // Identificador para la lógica de subdominios dinámica
            $table->string('tenant_id'); 
            
            // URL pública segura usando UUID para evitar que sea adivinable
            $table->uuid('uuid')->unique(); 
            
            $table->string('title');
            $table->text('description')->nullable();
            
            // Protección opcional con contraseña para el cliente
            $table->string('password')->nullable(); 
            
            // Fecha en que el link dejará de funcionar (concepto desechable)[cite: 2]
            $table->timestamp('expires_at')->nullable(); 
            
            // Relación con el usuario (Freelancer) que crea la entrega
            // IMPORTANTE: Esta tabla debe crearse DESPUÉS de la tabla 'users'
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};