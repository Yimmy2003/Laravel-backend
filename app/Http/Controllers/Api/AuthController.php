<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use App\Models\Rol;
use App\Models\Alumno;
use App\Models\Profesor;
use App\Http\Resources\UsuarioResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // ❗ SOLO Alumno y Profesor pueden registrarse
        $validationRules = [
            'nombre' => 'required|string|max:150',
            'email' => 'required|string|email|max:150|unique:usuarios',
            'password' => 'required|string|min:6',
            'rol' => 'required|string|in:Alumno,Profesor',
            'carrera_id' => 'required|exists:carreras,id',
        ];

        $request->validate($validationRules);

        // 🔐 Regla de negocio:
        // Profesor => estado false
        // Alumno   => estado true
        $estado = $request->rol === 'Profesor' ? false : true;

        $usuario = Usuario::create([
            'nombre' => $request->nombre,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'estado' => $estado,
        ]);

        // Asignar rol
        $rol = Rol::where('nombre', $request->rol)->firstOrFail();
        $usuario->roles()->attach($rol->id);

        // Si es Profesor, crear registro en tabla profesores con carrera_id
        if ($request->rol === 'Profesor') {
            Profesor::create([
                'usuario_id' => $usuario->id,
                'carrera_id' => $request->carrera_id,
            ]);
        }

        // Si es Alumno, crear registro en tabla alumnos con carrera_id
        if ($request->rol === 'Alumno') {
            Alumno::create([
                'usuario_id' => $usuario->id,
                'carrera_id' => $request->carrera_id,
                'semestre' => 1, // Semestre por defecto
            ]);
        }

        $usuario->load('roles');

        return response()->json([
            'success' => true,
            'message' => $estado
                ? 'Usuario registrado exitosamente'
                : 'Registro exitoso. Tu cuenta está pendiente de aprobación por un administrador.',
            'data' => [
                'usuario' => new UsuarioResource($usuario),
            ]
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $usuario = Usuario::where('email', $request->email)->first();

        if (!$usuario || !Hash::check($request->password, $usuario->password)) {
            throw ValidationException::withMessages([
                'email' => ['Las credenciales son incorrectas.'],
            ]);
        }

        // ❌ Bloquear usuarios no aprobados
        if (!$usuario->estado) {
            return response()->json([
                'success' => false,
                'message' => 'Tu cuenta está pendiente de aprobación por un administrador.',
            ], 403);
        }

        // Eliminar tokens anteriores
        $usuario->tokens()->delete();

        $usuario->load('roles', 'profesor', 'alumno');
        $token = $usuario->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login exitoso',
            'data' => [
                'usuario' => new UsuarioResource($usuario),
                'token' => $token,
            ]
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sesión cerrada exitosamente',
        ]);
    }

    public function me(Request $request)
    {
        $usuario = $request->user();
        $usuario->load(['roles', 'profesor', 'alumno.carrera']);

        return response()->json([
            'success' => true,
            'data' => new UsuarioResource($usuario),
        ]);
    }
}