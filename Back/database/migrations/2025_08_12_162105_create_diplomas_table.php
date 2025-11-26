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
        Schema::create('diplomas', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('version');
            $table->string('title');
            $table->timestamp('creation_date');
            $table->string('duration');
            $table->string('description');
            $table->string('enrollment_requirements');
            $table->string('certification_requirements');
            $table->string('notes')->nullable();
            $table->string('foto')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diplomas');
    }
};
