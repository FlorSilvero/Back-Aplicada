<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('diplomas', function (Blueprint $table) {
            $table->date('start_date')->nullable();
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->date('start_date')->nullable();
        });
    }

    public function down()
    {
        Schema::table('diplomas', function (Blueprint $table) {
            $table->dropColumn('start_date');
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn('start_date');
        });
    }
};
