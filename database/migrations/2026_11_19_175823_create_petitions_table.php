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
        Schema::create('petitions', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 255);
            $table->text('descripcion');
            $table->text('destinatario');
            $table->integer('firmantes')->default(0);
            $table->enum('estado', ['aceptada', 'pendiente'])->default('pendiente');
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('categoria_id')->constrained('categories');
            $table->string('image', 255)->nullable(); // appears in the expected schema
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('petitions');
    }
};
