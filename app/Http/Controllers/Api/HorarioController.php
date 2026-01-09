<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Horario;
use Illuminate\Http\Request;

class HorarioController extends Controller
{
    public function index(Request $request)
    {
        $query = Horario::with(['materia.carrera', 'profesor.usuario', 'periodo']);

        if ($request->has('periodo_id')) {
            $query->where('periodo_id', $request->periodo_id);
        }

        if ($request->has('dia')) {
            $query->where('dia', $request->dia);
        }

        if ($request->has('materia_id')) {
            $query->where('materia_id', $request->materia_id);
        }

        if ($request->has('carrera_id')) {
            $query->whereHas('materia', function ($q) use ($request) {
                $q->where('carrera_id', $request->carrera_id);
            });
        }

        $horarios = $query->get();

        return response()->json([
            'success' => true,
            'data' => $horarios,
        ]);
    }

    public function show($id)
    {
        $horario = Horario::with(['materia.carrera', 'profesor.usuario', 'periodo'])
            ->withCount('inscripciones')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $horario,
        ]);
    }

    public function alumnos($id)
    {
        $horario = Horario::with(['alumnos.usuario', 'alumnos.carrera'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'horario' => $horario->only(['id', 'dia', 'hora_inicio', 'hora_fin']),
                'alumnos' => $horario->alumnos,
            ]
        ]);
    }
}
