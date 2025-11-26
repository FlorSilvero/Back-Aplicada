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
        // Agregar campos a la tabla diplomas
        Schema::table('diplomas', function (Blueprint $table) {
            $table->text('introduction')->nullable()->after('creation_date'); // Introducción breve para listados
            $table->longText('contenido')->nullable()->after('description');  // Contenido detallado del diploma
        });

        // Agregar campos a la tabla courses
        Schema::table('courses', function (Blueprint $table) {
            $table->text('introduction')->nullable()->after('creation_date'); // Introducción breve para listados
            $table->longText('contenido')->nullable()->after('description');  // Contenido detallado del curso
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remover campos de la tabla diplomas
        Schema::table('diplomas', function (Blueprint $table) {
            $table->dropColumn(['introduction', 'contenido']);
        });

        // Remover campos de la tabla courses
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['introduction', 'contenido']);
        });
    }
};
