<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\MateriaResource;
use App\Models\Materia;
use Illuminate\Http\Request;

class MateriaAdminController extends Controller
{
    public function index()
    {
        $materias = Materia::with('carrera')->paginate(15);

        return response()->json([
            'success' => true,
            'data' => MateriaResource::collection($materias),
            'pagination' => [
                'total' => $materias->total(),
                'per_page' => $materias->perPage(),
                'current_page' => $materias->currentPage(),
                'last_page' => $materias->lastPage(),
            ]
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
            'nivel' => 'required|integer|min:1|max:10',
            'paralelo' => 'required|string|max:5|in:A,B,C,D,E',
            'carrera_id' => 'required|exists:carreras,id',
        ]);

        $materia = Materia::create($request->all());
        $materia->load('carrera');

        return response()->json([
            'success' => true,
            'message' => 'Materia creada exitosamente',
            'data' => new MateriaResource($materia),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $materia = Materia::findOrFail($id);

        $request->validate([
            'nombre' => 'string|max:150',
            'nivel' => 'integer|min:1|max:10',
            'paralelo' => 'string|max:5|in:A,B,C,D,E',
            'carrera_id' => 'exists:carreras,id',
        ]);

        $materia->update($request->all());
        $materia->load('carrera');

        return response()->json([
            'success' => true,
            'message' => 'Materia actualizada exitosamente',
            'data' => new MateriaResource($materia),
        ]);
    }

    public function destroy($id)
    {
        $materia = Materia::findOrFail($id);

        if ($materia->horarios()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'No puedes eliminar una materia que tiene horarios',
            ], 400);
        }

        $materia->delete();

        return response()->json([
            'success' => true,
            'message' => 'Materia eliminada exitosamente',
        ]);
    }
}
