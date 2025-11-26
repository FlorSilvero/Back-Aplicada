<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('materials', function (Blueprint $table) {
            // Campo booleano, no nulo y con valor por defecto
            $table->boolean('status_url')->default(true)->after('resource_url');
            
            // Campo timestamp opcional (última verificación)
            $table->timestamp('last_checked_at')->nullable()->after('status_url');
        });
    }

    public function down()
    {
        Schema::table('materials', function (Blueprint $table) {
            $table->dropColumn(['status_url', 'last_checked_at']);
        });
    }
};
