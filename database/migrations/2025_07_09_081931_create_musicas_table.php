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
        Schema::create('musicas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('artista');
            $table->string('album')->nullable();
            $table->string('genero');
            $table->date('fecha_lanzamiento');
            $table->integer('duracion_segundos'); // duración en segundos
            $table->string('url_portada')->nullable(); // URL de imagen de portada
            $table->string('url_audio')->nullable();   // URL del archivo de audio
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('musicas');
    }
};
