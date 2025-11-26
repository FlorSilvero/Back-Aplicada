<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    public function run()
    {
        Author::firstOrCreate([
            'email' => 'gabo@example.com'
        ], [
            'name' => 'Gabriel',
            'last_name' => 'García Márquez',
            'dni' => '12345678',
            'specialty' => 'Literatura'
        ]);

        Author::firstOrCreate([
            'email' => 'curie@example.com'
        ], [
            'name' => 'Marie',
            'last_name' => 'Curie',
            'dni' => '87654321',
            'specialty' => 'Ciencias'
        ]);

        Author::firstOrCreate([
            'email' => 'leo@example.com'
        ], [
            'name' => 'Leonardo',
            'last_name' => 'Da Vinci',
            'dni' => '11223344',
            'specialty' => 'Arte y Ciencia'
        ]);

        Author::firstOrCreate([
            'email' => 'ada@example.com'
        ], [
            'name' => 'Ada',
            'last_name' => 'Lovelace',
            'dni' => '44332211',
            'specialty' => 'Matemática / Computación'
        ]);
    }
}
