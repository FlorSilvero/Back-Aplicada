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
        Schema::table('diplomas', function (Blueprint $table) {
            $table->string('enrollment_requirements')->nullable()->change();
            $table->string('certification_requirements')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('diplomas', function (Blueprint $table) {
            $table->string('enrollment_requirements')->nullable(false)->change();
            $table->string('certification_requirements')->nullable(false)->change();
        });
    }
};
