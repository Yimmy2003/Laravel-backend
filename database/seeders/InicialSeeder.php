<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rol;
use App\Models\Usuario;
use App\Models\Carrera;
use App\Models\Materia;
use App\Models\Periodo;
use App\Models\Profesor;
use App\Models\Alumno;
use App\Models\Horario;
use Illuminate\Support\Facades\Hash;

class InicialSeeder extends Seeder
{
    public function run(): void
    {
        // Crear roles (idempotente)
        $roles = collect([
            ['nombre' => 'Administrador', 'descripcion' => 'Administrador del sistema'],
            ['nombre' => 'Profesor', 'descripcion' => 'Profesor de la institución'],
            ['nombre' => 'Alumno', 'descripcion' => 'Estudiante de la institución'],
        ])->mapWithKeys(function ($r) {
            $model = Rol::firstOrCreate(['nombre' => $r['nombre']], ['descripcion' => $r['descripcion']]);
            return [$r['nombre'] => $model];
        });

        // Crear carreras (idempotente)
        $carreras = collect([
            ['nombre' => 'Ingeniería en Sistemas Computacionales', 'descripcion' => 'Carrera enfocada en desarrollo de software'],
            ['nombre' => 'Ingeniería Industrial', 'descripcion' => 'Carrera enfocada en procesos industriales'],
            ['nombre' => 'Arquitectura', 'descripcion' => 'Carrera de diseño arquitectónico'],
        ])->mapWithKeys(function ($c) {
            $model = Carrera::firstOrCreate(['nombre' => $c['nombre']], ['descripcion' => $c['descripcion']]);
            return [$c['nombre'] => $model];
        });

        // Crear materias para Sistemas (idempotente)
        $isc = $carreras['Ingeniería en Sistemas Computacionales'];
        foreach ([
            ['nombre' => 'Programación Web', 'nivel' => 3, 'paralelo' => 'A'],
            ['nombre' => 'Programación Web', 'nivel' => 3, 'paralelo' => 'B'],
            ['nombre' => 'Base de Datos', 'nivel' => 4, 'paralelo' => 'A'],
            ['nombre' => 'Base de Datos', 'nivel' => 4, 'paralelo' => 'B'],
            ['nombre' => 'Desarrollo Móvil', 'nivel' => 5, 'paralelo' => 'A'],
            ['nombre' => 'Redes de Computadoras', 'nivel' => 4, 'paralelo' => 'A'],
        ] as $m) {
            Materia::firstOrCreate(
                ['nombre' => $m['nombre'], 'nivel' => $m['nivel'], 'paralelo' => $m['paralelo'], 'carrera_id' => $isc->id]
            );
        }

        // Crear periodo activo (idempotente)
        $periodo = Periodo::firstOrCreate(
            ['nombre' => 'Enero-Junio 2025'],
            ['fecha_inicio' => '2025-01-13', 'fecha_fin' => '2025-06-20', 'activo' => true]
        );

        // Crear usuarios profesores
        $profesorUser1 = Usuario::firstOrCreate([
            'nombre' => 'Dr. Juan Pérez',
            'email' => 'juan.perez@escuela.edu',
        ], [
            'password' => Hash::make('password123'),
            'estado' => true,
        ]);
        $profesorUser1->roles()->syncWithoutDetaching([$roles['Profesor']->id]);

        $profesorUser2 = Usuario::firstOrCreate([
            'nombre' => 'Mtra. María García',
            'email' => 'maria.garcia@escuela.edu',
        ], [
            'password' => Hash::make('password123'),
            'estado' => true,
        ]);
        $profesorUser2->roles()->syncWithoutDetaching([$roles['Profesor']->id]);

        // Crear perfiles de profesor
        $profesor1 = Profesor::firstOrCreate(
            ['usuario_id' => $profesorUser1->id],
            ['titulo' => 'Doctor', 'especialidad' => 'Desarrollo Web']
        );

        $profesor2 = Profesor::firstOrCreate(
            ['usuario_id' => $profesorUser2->id],
            ['titulo' => 'Maestra', 'especialidad' => 'Base de Datos']
        );

        // Crear usuarios alumnos
        $alumnoUser1 = Usuario::firstOrCreate([
            'nombre' => 'Carlos Rodríguez',
            'email' => 'carlos.rodriguez@alumno.edu',
        ], [
            'password' => Hash::make('password123'),
            'estado' => true,
        ]);
        $alumnoUser1->roles()->syncWithoutDetaching([$roles['Alumno']->id]);

        $alumnoUser2 = Usuario::firstOrCreate([
            'nombre' => 'Ana López',
            'email' => 'ana.lopez@alumno.edu',
        ], [
            'password' => Hash::make('password123'),
            'estado' => true,
        ]);
        $alumnoUser2->roles()->syncWithoutDetaching([$roles['Alumno']->id]);

        // Crear perfiles de alumno
        Alumno::firstOrCreate(
            ['usuario_id' => $alumnoUser1->id],
            ['carrera_id' => $isc->id, 'semestre' => 4]
        );

        Alumno::firstOrCreate(
            ['usuario_id' => $alumnoUser2->id],
            ['carrera_id' => $isc->id, 'semestre' => 4]
        );

        // Los horarios ahora son creados por los profesores desde la aplicación
        // Este seeder solo asegura que existan usuarios y periodo activo

        echo "✅ Datos iniciales creados correctamente\n";
        echo "📧 Email profesor: juan.perez@escuela.edu\n";
        echo "📧 Email alumno: carlos.rodriguez@alumno.edu\n";
        echo "🔑 Password todos: password123\n";
    }
}
