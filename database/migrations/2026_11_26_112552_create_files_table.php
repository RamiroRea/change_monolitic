<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('files', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();       // nombre del archivo
            $table->string('file_path')->nullable();  // ruta: peticiones/nombre.jpg
            // Si se borra la petición, se borran sus archivos (cascade)
            $table->foreignId('petition_id')->references('id')->on('petitions')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('files');
    }
};
