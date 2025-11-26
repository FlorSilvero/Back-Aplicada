<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear usuario administrador
        $admin = User::create([
            'username' => 'admin',
            'name' => 'Administrador',
            'email' => 'admin@sistema.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Crear usuario normal
        $user = User::create([
            'username' => 'usuario',
            'name' => 'Usuario',
            'email' => 'usuario@sistema.com',
            'password' => Hash::make('usuario123'),
            'role' => 'user',
            'is_active' => true,
        ]);

        $this->command->info('✅ Usuarios creados exitosamente:');
        $this->command->info('   👤 Admin: admin@sistema.com / admin123');
        $this->command->info('   👤 User: usuario@sistema.com / usuario123');
    }
}
