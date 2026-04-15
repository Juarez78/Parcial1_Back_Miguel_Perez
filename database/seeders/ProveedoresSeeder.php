<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProveedoresSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('proveedores')->insert([
            ['nombre' => 'Proveedor 1', 'telefono' => '123456789', 'estado' => true,
            'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Proveedor 2', 'telefono' => '987654321', 'estado' => true,
            'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Proveedor 3', 'telefono' => '456789123', 'estado' => true,
            'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Proveedor 4', 'telefono' => '321654987',  'estado' => true,
            'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
