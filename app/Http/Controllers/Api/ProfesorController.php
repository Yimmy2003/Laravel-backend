<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Periodo;
use App\Models\Horario;
use Illuminate\Http\Request;

class ProfesorController extends Controller
{
    public function misHorarios(Request $request)
    {
        $usuario = $request->user();
        $profesor = $usuario->profesor;

        if (!$profesor) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no es profesor',
            ], 403);
        }

        $periodoActivo = Periodo::where('activo', true)->first();

        if (!$periodoActivo) {
            return response()->json([
                'success' => false,
                'message' => 'No hay periodo activo',
            ], 404);
        }

        $horarios = $profesor->horarios()
            ->where('periodo_id', $periodoActivo->id)
            ->with(['materia.carrera', 'periodo', 'paralelo'])
            ->withCount('inscripciones')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'periodo' => $periodoActivo,
                'horarios' => $horarios,
            ]
        ]);
    }

    public function misAlumnos(Request $request)
    {
        $usuario = $request->user();
        $profesor = $usuario->profesor;

        if (!$profesor) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no es profesor',
            ], 403);
        }

        $periodoActivo = Periodo::where('activo', true)->first();

        if (!$periodoActivo) {
            return response()->json([
                'success' => false,
                'message' => 'No hay periodo activo',
            ], 404);
        }

        $horarios = $profesor->horarios()
            ->where('periodo_id', $periodoActivo->id)
            ->with(['materia', 'alumnos.usuario', 'alumnos.carrera'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $horarios,
        ]);
    }

    public function crearHorario(Request $request)
    {
        $usuario = $request->user();
        $profesor = $usuario->profesor;

        if (!$profesor) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no es profesor',
            ], 403);
        }

        $request->validate([
            'materia_id' => 'required|exists:materias,id',
            'paralelo_id' => 'required|exists:paralelos,id',
            'dia' => 'required|in:Lunes,Martes,Miércoles,Jueves,Viernes,Sábado,Domingo',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio',
            'aula' => 'required|string|max:50',
            'numero_estudiantes' => 'nullable|integer|min:1',
        ]);

        $periodoActivo = Periodo::where('activo', true)->first();

        if (!$periodoActivo) {
            return response()->json([
                'success' => false,
                'message' => 'No hay periodo activo',
            ], 404);
        }

        // Verificar que la materia pertenezca a la carrera del profesor
        $materia = \App\Models\Materia::find($request->materia_id);
        if ($materia->carrera_id !== $profesor->carrera_id) {
            return response()->json([
                'success' => false,
                'message' => 'La materia no pertenece a tu carrera',
            ], 403);
        }

        $horario = Horario::create([
            'profesor_id' => $profesor->id,
            'materia_id' => $request->materia_id,
            'paralelo_id' => $request->paralelo_id,
            'periodo_id' => $periodoActivo->id,
            'dia' => $request->dia,
            'hora_inicio' => $request->hora_inicio,
            'hora_fin' => $request->hora_fin,
            'aula' => $request->aula,
            'cupo_maximo' => $request->numero_estudiantes ?? 30,
        ]);

        $horario->load(['materia.carrera', 'periodo', 'paralelo']);

        return response()->json([
            'success' => true,
            'message' => 'Horario creado exitosamente',
            'data' => $horario,
        ], 201);
    }

    public function actualizarHorario(Request $request, $id)
    {
        $usuario = $request->user();
        $profesor = $usuario->profesor;

        if (!$profesor) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no es profesor',
            ], 403);
        }

        $horario = Horario::find($id);

        if (!$horario) {
            return response()->json([
                'success' => false,
                'message' => 'Horario no encontrado',
            ], 404);
        }

        // Verificar que el horario pertenezca al profesor
        if ($horario->profesor_id !== $profesor->id) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permiso para editar este horario',
            ], 403);
        }

        $request->validate([
            'materia_id' => 'required|exists:materias,id',
            'paralelo_id' => 'required|exists:paralelos,id',
            'dia' => 'required|in:Lunes,Martes,Miércoles,Jueves,Viernes,Sábado,Domingo',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio',
            'aula' => 'required|string|max:50',
            'numero_estudiantes' => 'nullable|integer|min:1',
        ]);

        // Verificar que la materia pertenezca a la carrera del profesor
        $materia = \App\Models\Materia::find($request->materia_id);
        if ($materia->carrera_id !== $profesor->carrera_id) {
            return response()->json([
                'success' => false,
                'message' => 'La materia no pertenece a tu carrera',
            ], 403);
        }

        $horario->update([
            'materia_id' => $request->materia_id,
            'paralelo_id' => $request->paralelo_id,
            'dia' => $request->dia,
            'hora_inicio' => $request->hora_inicio,
            'hora_fin' => $request->hora_fin,
            'aula' => $request->aula,
            'cupo_maximo' => $request->numero_estudiantes ?? 30,
        ]);

        $horario->load(['materia.carrera', 'periodo', 'paralelo']);

        return response()->json([
            'success' => true,
            'message' => 'Horario actualizado exitosamente',
            'data' => $horario,
        ]);
    }

    public function eliminarHorario(Request $request, $id)
    {
        $usuario = $request->user();
        $profesor = $usuario->profesor;

        if (!$profesor) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no es profesor',
            ], 403);
        }

        $horario = Horario::find($id);

        if (!$horario) {
            return response()->json([
                'success' => false,
                'message' => 'Horario no encontrado',
            ], 404);
        }

        // Verificar que el horario pertenezca al profesor
        if ($horario->profesor_id !== $profesor->id) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permiso para eliminar este horario',
            ], 403);
        }

        // Verificar si hay inscripciones
        $inscripcionesCount = $horario->inscripciones()->count();
        if ($inscripcionesCount > 0) {
            return response()->json([
                'success' => false,
                'message' => "No puedes eliminar este horario porque tiene {$inscripcionesCount} estudiante(s) inscrito(s)",
            ], 400);
        }

        $horario->delete();

        return response()->json([
            'success' => true,
            'message' => 'Horario eliminado exitosamente',
        ]);
    }
}
