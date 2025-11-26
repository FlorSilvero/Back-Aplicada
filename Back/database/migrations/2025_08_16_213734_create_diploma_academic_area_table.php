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
        Schema::create('diploma_academic_area', function (Blueprint $table) {
            $table->id();
            $table->foreignId('diploma_id')->constrained('diplomas')->onDelete('cascade');
            $table->foreignId('academic_area_id')->constrained('academic_areas')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diploma_academic_area');
    }
};
