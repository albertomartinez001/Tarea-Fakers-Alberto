<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Catedratico;
use App\Models\Curso;
use App\Models\Alumno;

class CursoCatedraticoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear los 10,000 alumnos perfectos en minúsculas
        Alumno::factory()->count(10000)->create();

        // 2. Crear los 250 catedráticos
        $catedraticos = Catedratico::factory()->count(250)->create();

        // 3. Crear los 1,500 cursos
        foreach ($catedraticos as $catedratico) {
            Curso::factory()->count(6)->create([
                'catedratico_id' => $catedratico->id
            ]);
        }
    }
}