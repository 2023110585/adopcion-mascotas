<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mascotas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('especie', 20);
            $table->string('raza', 100);
            $table->unsignedSmallInteger('edad_meses');
            $table->string('sexo', 10);
            $table->string('tamano', 20)->default('Mediano');
            $table->string('estado', 20)->default('Disponible');
            $table->text('descripcion');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mascotas');
    }
};
