<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Horario;
use App\Models\Periodo;
use Illuminate\Http\Request;

class AlumnoController extends Controller
{
    public function miHorario(Request $request)
    {
        $usuario = $request->user();
        $alumno = $usuario->alumno;

        if (!$alumno) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no es alumno',
            ], 403);
        }

        $periodoActivo = Periodo::where('activo', true)->first();

        if (!$periodoActivo) {
            return response()->json([
                'success' => false,
                'message' => 'No hay periodo activo',
            ], 404);
        }

        $horarios = $alumno->horarios()
            ->where('periodo_id', $periodoActivo->id)
            ->with(['materia', 'profesor.usuario', 'periodo'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'periodo' => $periodoActivo,
                'horarios' => $horarios,
            ]
        ]);
    }

    public function horariosDisponibles(Request $request)
    {
        $usuario = $request->user();
        $alumno = $usuario->alumno;

        if (!$alumno) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no es alumno',
            ], 403);
        }

        $periodoActivo = Periodo::where('activo', true)->first();

        if (!$periodoActivo) {
            return response()->json([
                'success' => false,
                'message' => 'No hay periodo activo',
            ], 404);
        }

        // Horarios de la carrera del alumno
        $horarios = Horario::where('periodo_id', $periodoActivo->id)
            ->whereHas('materia', function ($query) use ($alumno) {
                $query->where('carrera_id', $alumno->carrera_id);
            })
            ->with(['materia', 'profesor.usuario', 'periodo', 'paralelo'])
            ->withCount('inscripciones')
            ->get()
            ->map(function ($horario) {
                // Agregar el nombre del profesor al objeto
                if ($horario->profesor && $horario->profesor->usuario) {
                    $horario->profesor->nombre = $horario->profesor->usuario->nombre;
                }
                return $horario;
            });

        // Filtrar horarios en los que ya está inscrito
        $horariosInscritos = $alumno->horarios()
            ->where('periodo_id', $periodoActivo->id)
            ->pluck('horarios.id')
            ->toArray();

        $horariosDisponibles = $horarios->reject(function ($horario) use ($horariosInscritos) {
            return in_array($horario->id, $horariosInscritos);
        });

        return response()->json([
            'success' => true,
            'data' => $horariosDisponibles->values(),
        ]);
    }
}
