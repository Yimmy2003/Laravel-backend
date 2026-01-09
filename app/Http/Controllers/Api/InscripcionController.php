<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Inscripcion;
use App\Models\Horario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InscripcionController extends Controller
{
    public function inscribirse(Request $request)
    {
        $request->validate([
            'horario_id' => 'required|exists:horarios,id',
        ]);

        $usuario = $request->user();
        $alumno = $usuario->alumno;

        if (!$alumno) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no es alumno',
            ], 403);
        }

        $horario = Horario::with(['materia', 'periodo'])->findOrFail($request->horario_id);

        // Verificar si ya está inscrito
        $yaInscrito = Inscripcion::where('alumno_id', $alumno->id)
            ->where('horario_id', $horario->id)
            ->exists();

        if ($yaInscrito) {
            return response()->json([
                'success' => false,
                'message' => 'Ya estás inscrito en este horario',
            ], 400);
        }

        // Verificar traslape de horarios
        $traslape = $alumno->horarios()
            ->where('periodo_id', $horario->periodo_id)
            ->where('dia', $horario->dia)
            ->where(function ($query) use ($horario) {
                $query->whereBetween('hora_inicio', [$horario->hora_inicio, $horario->hora_fin])
                    ->orWhereBetween('hora_fin', [$horario->hora_inicio, $horario->hora_fin])
                    ->orWhere(function ($q) use ($horario) {
                        $q->where('hora_inicio', '<=', $horario->hora_inicio)
                          ->where('hora_fin', '>=', $horario->hora_fin);
                    });
            })
            ->exists();

        if ($traslape) {
            return response()->json([
                'success' => false,
                'message' => 'Este horario se traslapa con otro en el que ya estás inscrito',
            ], 400);
        }

        $inscripcion = Inscripcion::create([
            'alumno_id' => $alumno->id,
            'horario_id' => $horario->id,
            'fecha_inscripcion' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Inscripción exitosa',
            'data' => $inscripcion->load('horario.materia'),
        ], 201);
    }

    public function desinscribirse($inscripcionId)
    {
        $usuario = auth()->user();
        $alumno = $usuario->alumno;

        if (!$alumno) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no es alumno',
            ], 403);
        }

        $inscripcion = Inscripcion::where('id', $inscripcionId)
            ->where('alumno_id', $alumno->id)
            ->firstOrFail();

        $inscripcion->delete();

        return response()->json([
            'success' => true,
            'message' => 'Desinscripción exitosa',
        ]);
    }

    public function misInscripciones(Request $request)
    {
        $usuario = $request->user();
        $alumno = $usuario->alumno;

        if (!$alumno) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no es alumno',
            ], 403);
        }

        $inscripciones = Inscripcion::where('alumno_id', $alumno->id)
            ->with(['horario.materia', 'horario.profesor.usuario', 'horario.periodo'])
            ->orderBy('fecha_inscripcion', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $inscripciones,
        ]);
    }
}
