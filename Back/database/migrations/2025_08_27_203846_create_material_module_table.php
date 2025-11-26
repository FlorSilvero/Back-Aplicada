<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_module', function (Blueprint $table) {
            $table->id();

            // FK hacia materials
            $table->foreignId('material_id')
                ->constrained()
                ->cascadeOnDelete();

            // FK hacia modules
            $table->foreignId('module_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->timestamps();

            // Para evitar duplicados
            $table->unique(['material_id', 'module_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_module');
    }
};
