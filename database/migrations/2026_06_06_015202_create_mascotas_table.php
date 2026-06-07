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
        Schema::create('mascotas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->enum('especie', ['perro', 'gato', 'conejo', 'ave', 'otro']);
            $table->string('raza')->nullable();
            $table->enum('edad', ['cachorro', 'joven', 'adulto', 'senior']);
            $table->enum('tamano', ['pequeno', 'mediano', 'grande'])->nullable();
            $table->enum('sexo', ['macho', 'hembra']);
            $table->text('descripcion')->nullable();
            $table->enum('estado', ['disponible', 'en_proceso', 'adoptado', 'no_disponible'])->default('disponible');
            $table->string('foto')->nullable();
            $table->text('estado_salud')->nullable();
            $table->boolean('vacunado')->default(false);
            $table->boolean('esterilizado')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mascotas');
    }
};
