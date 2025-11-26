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
        // Eliminar campo version de la tabla diplomas
        Schema::table('diplomas', function (Blueprint $table) {
            $table->dropColumn('version');
        });

        // Eliminar campo version de la tabla courses
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn('version');
        });

        // Eliminar campo version de la tabla modules
        Schema::table('modules', function (Blueprint $table) {
            $table->dropColumn('version');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Restaurar campo version en la tabla diplomas
        Schema::table('diplomas', function (Blueprint $table) {
            $table->string('version')->after('id');
        });

        // Restaurar campo version en la tabla courses
        Schema::table('courses', function (Blueprint $table) {
            $table->string('version')->after('id');
        });

        // Restaurar campo version en la tabla modules
        Schema::table('modules', function (Blueprint $table) {
            $table->string('version')->after('id');
        });
    }
};
