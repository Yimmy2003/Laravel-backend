<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\HorarioResource;
use App\Models\Horario;
use Illuminate\Http\Request;

class HorarioAdminController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'materia_id' => 'required|exists:materias,id',
            'profesor_id' => 'required|exists:profesores,id',
            'periodo_id' => 'required|exists:periodos,id',
            'dia' => 'required|string|in:Lunes,Martes,Miércoles,Jueves,Viernes,Sábado,Domingo',
            'hora_inicio' => 'required|date_format:H:i:s',
            'hora_fin' => 'required|date_format:H:i:s|after:hora_inicio',
        ]);

        $horario = Horario::create($request->all());
        $horario->load(['materia', 'profesor.usuario', 'periodo']);

        return response()->json([
            'success' => true,
            'message' => 'Horario creado exitosamente',
            'data' => new HorarioResource($horario),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $horario = Horario::findOrFail($id);

        $request->validate([
            'materia_id' => 'exists:materias,id',
            'profesor_id' => 'exists:profesores,id',
            'periodo_id' => 'exists:periodos,id',
            'dia' => 'string|in:Lunes,Martes,Miércoles,Jueves,Viernes,Sábado,Domingo',
            'hora_inicio' => 'date_format:H:i:s',
            'hora_fin' => 'date_format:H:i:s|after:hora_inicio',
        ]);

        $horario->update($request->all());
        $horario->load(['materia', 'profesor.usuario', 'periodo']);

        return response()->json([
            'success' => true,
            'message' => 'Horario actualizado exitosamente',
            'data' => new HorarioResource($horario),
        ]);
    }

    public function destroy($id)
    {
        $horario = Horario::findOrFail($id);

        if ($horario->inscripciones()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'No puedes eliminar un horario que tiene inscripciones',
            ], 400);
        }

        $horario->delete();

        return response()->json([
            'success' => true,
            'message' => 'Horario eliminado exitosamente',
        ]);
    }
}
