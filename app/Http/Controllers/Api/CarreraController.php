<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Carrera;

class CarreraController extends Controller
{
    public function index()
    {
        $carreras = Carrera::all();

        return response()->json([
            'success' => true,
            'data' => $carreras,
        ]);
    }

    public function show($id)
    {
        $carrera = Carrera::with('materias')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $carrera,
        ]);
    }
}
