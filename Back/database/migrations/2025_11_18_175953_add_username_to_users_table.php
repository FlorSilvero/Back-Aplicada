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
        Schema::table('users', function (Blueprint $table) {
            // Primero agregar la columna como nullable
            $table->string('username')->nullable()->after('name');
        });

        // Actualizar usuarios existentes con un username basado en email
        // Usar un enfoque que maneje duplicados agregando el ID si es necesario
        \DB::statement("
            UPDATE users u1
            SET username = CASE 
                WHEN EXISTS (
                    SELECT 1 FROM users u2 
                    WHERE u2.id < u1.id 
                    AND LOWER(SPLIT_PART(u2.email, '@', 1)) = LOWER(SPLIT_PART(u1.email, '@', 1))
                ) THEN LOWER(SPLIT_PART(u1.email, '@', 1)) || '_' || u1.id::text
                ELSE LOWER(SPLIT_PART(u1.email, '@', 1))
            END
            WHERE u1.username IS NULL AND u1.email IS NOT NULL
        ");

        // Si hay usuarios sin email, usar el ID como username
        \DB::statement("
            UPDATE users 
            SET username = 'user_' || id::text
            WHERE username IS NULL OR username = ''
        ");

        // Ahora hacer la columna NOT NULL y unique
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable(false)->unique()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('username');
        });
    }
};
