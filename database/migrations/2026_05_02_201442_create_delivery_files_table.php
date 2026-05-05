<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('delivery_id')->constrained()->onDelete('cascade');
            $table->string('file_path'); // Ruta en el disco (Local o S3)[cite: 3]
            $table->string('original_name'); // Nombre real del archivo para la descarga
            $table->bigInteger('file_size');
            $table->string('mime_type')->nullable(); // Seguridad: validar tipo de archivo[cite: 2]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_files');
    }
};