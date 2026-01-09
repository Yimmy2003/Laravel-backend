<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Periodo;

class PeriodoController extends Controller
{
    public function index()
    {
        $periodos = Periodo::orderBy('fecha_inicio', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $periodos,
        ]);
    }

    public function activo()
    {
        $periodo = Periodo::where('activo', true)->first();

        if (!$periodo) {
            return response()->json([
                'success' => false,
                'message' => 'No hay periodo activo',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $periodo,
        ]);
    }
}
