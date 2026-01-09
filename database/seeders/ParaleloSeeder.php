<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Paralelo;

class ParaleloSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paralelos = [
            ['nombre' => 'A', 'descripcion' => 'Paralelo A', 'activo' => true],
            ['nombre' => 'B', 'descripcion' => 'Paralelo B', 'activo' => true],
            ['nombre' => 'C', 'descripcion' => 'Paralelo C', 'activo' => true],
            ['nombre' => 'D', 'descripcion' => 'Paralelo D', 'activo' => true],
            ['nombre' => 'E', 'descripcion' => 'Paralelo E', 'activo' => true],
            ['nombre' => 'F', 'descripcion' => 'Paralelo F', 'activo' => true],
            ['nombre' => 'G', 'descripcion' => 'Paralelo G', 'activo' => true],
            ['nombre' => 'H', 'descripcion' => 'Paralelo H', 'activo' => true],
        ];

        foreach ($paralelos as $paralelo) {
            Paralelo::create($paralelo);
        }
    }
}
