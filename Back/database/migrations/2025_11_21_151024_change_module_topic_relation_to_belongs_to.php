<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Cambia la relación Module-Topic de M:M a 1:M (belongsTo)
     */
    public function up(): void
    {
        // 1. Agregar columna topic_id a la tabla modules (nullable inicialmente, sin foreign key aún)
        Schema::table('modules', function (Blueprint $table) {
            $table->unsignedBigInteger('topic_id')->nullable()->after('foto');
        });

        // 2. Migrar datos: para cada módulo, tomar el primer topic_id de module_topic
        if (Schema::hasTable('module_topic')) {
            $moduleTopics = DB::table('module_topic')
                ->select('module_id', 'topic_id')
                ->orderBy('module_id')
                ->orderBy('id')
                ->get()
                ->groupBy('module_id');

            foreach ($moduleTopics as $moduleId => $topics) {
                // Tomar el primer topic_id para cada módulo
                $firstTopic = $topics->first();
                if ($firstTopic) {
                    DB::table('modules')
                        ->where('id', $moduleId)
                        ->update(['topic_id' => $firstTopic->topic_id]);
                }
            }
        }

        // 3. Asignar topic_id por defecto a módulos que no tienen uno
        // Obtener el primer topic disponible
        $defaultTopic = DB::table('topics')->orderBy('id')->first();
        
        if ($defaultTopic) {
            // Asignar el topic por defecto a todos los módulos que no tienen topic_id
            DB::table('modules')
                ->whereNull('topic_id')
                ->update(['topic_id' => $defaultTopic->id]);
        } else {
            // Si no hay topics disponibles, crear uno por defecto
            $defaultTopicId = DB::table('topics')->insertGetId([
                'name' => 'General',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            DB::table('modules')
                ->whereNull('topic_id')
                ->update(['topic_id' => $defaultTopicId]);
        }

        // 4. Hacer topic_id no nullable y agregar foreign key constraint
        Schema::table('modules', function (Blueprint $table) {
            $table->unsignedBigInteger('topic_id')->nullable(false)->change();
            $table->foreign('topic_id')->references('id')->on('topics')->onDelete('restrict');
        });

        // 5. Eliminar la tabla intermedia module_topic
        Schema::dropIfExists('module_topic');
    }

    /**
     * Reverse the migrations.
     * Revierte la relación de 1:M a M:M
     */
    public function down(): void
    {
        // 1. Recrear la tabla module_topic
        Schema::create('module_topic', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('modules')->onDelete('cascade');
            $table->foreignId('topic_id')->constrained('topics')->onDelete('cascade');
            $table->timestamps();
        });

        // 2. Migrar datos de vuelta: crear registros en module_topic desde modules
        $modules = DB::table('modules')
            ->whereNotNull('topic_id')
            ->select('id', 'topic_id')
            ->get();

        foreach ($modules as $module) {
            DB::table('module_topic')->insert([
                'module_id' => $module->id,
                'topic_id' => $module->topic_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 3. Eliminar la columna topic_id de modules
        Schema::table('modules', function (Blueprint $table) {
            $table->dropForeign(['topic_id']);
        });
        
        Schema::table('modules', function (Blueprint $table) {
            $table->dropColumn('topic_id');
        });
    }
};
