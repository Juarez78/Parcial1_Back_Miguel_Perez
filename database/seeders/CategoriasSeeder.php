<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categorias')->insert([
            ['nombre' => 'Electronica', 'estado' => true,
            'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Computadoras', 'estado' => true,
            'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Televisores', 'estado' => true,
            'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Telefonos', 'estado' => true,
            'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
