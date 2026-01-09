<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\CarreraResource;
use App\Models\Carrera;
use Illuminate\Http\Request;

class CarreraAdminController extends Controller
{
    public function index()
    {
        $carreras = Carrera::with('materias')->paginate(15);

        return response()->json([
            'success' => true,
            'data' => CarreraResource::collection($carreras),
            'pagination' => [
                'total' => $carreras->total(),
                'per_page' => $carreras->perPage(),
                'current_page' => $carreras->currentPage(),
                'last_page' => $carreras->lastPage(),
            ]
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:carreras',
            'descripcion' => 'nullable|string',
        ]);

        $carrera = Carrera::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Carrera creada exitosamente',
            'data' => new CarreraResource($carrera),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $carrera = Carrera::findOrFail($id);

        $request->validate([
            'nombre' => 'string|max:100|unique:carreras,nombre,' . $id,
            'descripcion' => 'nullable|string',
        ]);

        $carrera->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Carrera actualizada exitosamente',
            'data' => new CarreraResource($carrera),
        ]);
    }

    public function destroy($id)
    {
        $carrera = Carrera::findOrFail($id);

        if ($carrera->materias()->exists() || $carrera->alumnos()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'No puedes eliminar una carrera que tiene materias o alumnos',
            ], 400);
        }

        $carrera->delete();

        return response()->json([
            'success' => true,
            'message' => 'Carrera eliminada exitosamente',
        ]);
    }
}
