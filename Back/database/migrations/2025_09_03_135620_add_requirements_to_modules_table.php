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
        Schema::table('modules', function (Blueprint $table) {
            $table->text('enrollment_requirements')->nullable()->after('description');
            $table->text('certification_requirements')->nullable()->after('enrollment_requirements');
        });
    }

    public function down(): void
    {
        Schema::table('modules', function (Blueprint $table) {
            $table->dropColumn(['enrollment_requirements', 'certification_requirements']);
        });
    }

};
