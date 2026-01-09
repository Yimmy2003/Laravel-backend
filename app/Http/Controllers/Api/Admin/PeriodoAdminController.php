<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\PeriodoResource;
use App\Models\Periodo;
use Illuminate\Http\Request;

class PeriodoAdminController extends Controller
{
    public function index()
    {
        $periodos = Periodo::orderBy('fecha_inicio', 'desc')->paginate(15);

        return response()->json([
            'success' => true,
            'data' => PeriodoResource::collection($periodos),
            'pagination' => [
                'total' => $periodos->total(),
                'per_page' => $periodos->perPage(),
                'current_page' => $periodos->currentPage(),
                'last_page' => $periodos->lastPage(),
            ]
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:50|unique:periodos',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'activo' => 'boolean',
        ]);

        $periodo = Periodo::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Periodo creado exitosamente',
            'data' => new PeriodoResource($periodo),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $periodo = Periodo::findOrFail($id);

        $request->validate([
            'nombre' => 'string|max:50|unique:periodos,nombre,' . $id,
            'fecha_inicio' => 'date',
            'fecha_fin' => 'date|after:fecha_inicio',
            'activo' => 'boolean',
        ]);

        $periodo->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Periodo actualizado exitosamente',
            'data' => new PeriodoResource($periodo),
        ]);
    }

    public function destroy($id)
    {
        $periodo = Periodo::findOrFail($id);

        if ($periodo->horarios()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'No puedes eliminar un periodo que tiene horarios',
            ], 400);
        }

        $periodo->delete();

        return response()->json([
            'success' => true,
            'message' => 'Periodo eliminado exitosamente',
        ]);
    }

    public function activar($id)
    {
        $periodo = Periodo::findOrFail($id);

        // Desactivar otros periodos
        Periodo::where('id', '!=', $id)->update(['activo' => false]);

        // Activar el periodo seleccionado
        $periodo->update(['activo' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Periodo activado exitosamente',
            'data' => new PeriodoResource($periodo),
        ]);
    }
}
