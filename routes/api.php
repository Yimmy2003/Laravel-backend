<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AlumnoController;
use App\Http\Controllers\Api\ProfesorController;
use App\Http\Controllers\Api\HorarioController;
use App\Http\Controllers\Api\InscripcionController;
use App\Http\Controllers\Api\CarreraController;
use App\Http\Controllers\Api\MateriaController;
use App\Http\Controllers\Api\PeriodoController;
use App\Http\Controllers\Api\Admin\HorarioAdminController;
use App\Http\Controllers\Api\Admin\PeriodoAdminController;
use App\Http\Controllers\Api\Admin\CarreraAdminController;
use App\Http\Controllers\Api\Admin\MateriaAdminController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Rutas públicas
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Catálogos públicos (necesarios para registro)
Route::get('/carreras', [CarreraController::class, 'index']);

// Rutas protegidas
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Catálogos (acceso general autenticado)
    Route::get('/carreras/{id}', [CarreraController::class, 'show']);
    Route::get('/materias', [MateriaController::class, 'index']);
    Route::get('/materias/{id}', [MateriaController::class, 'show']);
    Route::get('/periodos', [PeriodoController::class, 'index']);
    Route::get('/periodos/activo', [PeriodoController::class, 'activo']);
    Route::get('/paralelos', function () {
        return response()->json(['success' => true, 'data' => \App\Models\Paralelo::where('activo', true)->get()]);
    });

    // Horarios
    Route::get('/horarios', [HorarioController::class, 'index']);
    Route::get('/horarios/{id}', [HorarioController::class, 'show']);
    Route::get('/horarios/{id}/alumnos', [HorarioController::class, 'alumnos']);

    // Alumno routes (protegido por middleware alumno)
    Route::middleware('alumno')->prefix('alumno')->group(function () {
        Route::get('/mi-horario', [AlumnoController::class, 'miHorario']);
        Route::get('/horarios-disponibles', [AlumnoController::class, 'horariosDisponibles']);
        Route::post('/inscribirse', [InscripcionController::class, 'inscribirse']);
        Route::delete('/desinscribirse/{inscripcionId}', [InscripcionController::class, 'desinscribirse']);
        Route::get('/mis-inscripciones', [InscripcionController::class, 'misInscripciones']);
    });

    // Profesor routes (protegido por middleware profesor)
    Route::middleware('profesor')->prefix('profesor')->group(function () {
        Route::get('/mis-horarios', [ProfesorController::class, 'misHorarios']);
        Route::get('/mis-alumnos', [ProfesorController::class, 'misAlumnos']);
        Route::post('/horarios', [ProfesorController::class, 'crearHorario']);
        Route::put('/horarios/{id}', [ProfesorController::class, 'actualizarHorario']);
        Route::delete('/horarios/{id}', [ProfesorController::class, 'eliminarHorario']);
    });

    // Admin routes (protegido por middleware admin)
    Route::middleware('admin')->prefix('admin')->group(function () {
        // Horarios
        Route::post('/horarios', [HorarioAdminController::class, 'store']);
        Route::put('/horarios/{id}', [HorarioAdminController::class, 'update']);
        Route::delete('/horarios/{id}', [HorarioAdminController::class, 'destroy']);

        // Periodos
        Route::get('/periodos/lista', [PeriodoAdminController::class, 'index']);
        Route::post('/periodos', [PeriodoAdminController::class, 'store']);
        Route::put('/periodos/{id}', [PeriodoAdminController::class, 'update']);
        Route::delete('/periodos/{id}', [PeriodoAdminController::class, 'destroy']);
        Route::put('/periodos/{id}/activar', [PeriodoAdminController::class, 'activar']);

        // Carreras
        Route::get('/carreras/lista', [CarreraAdminController::class, 'index']);
        Route::post('/carreras', [CarreraAdminController::class, 'store']);
        Route::put('/carreras/{id}', [CarreraAdminController::class, 'update']);
        Route::delete('/carreras/{id}', [CarreraAdminController::class, 'destroy']);

        // Materias
        Route::get('/materias/lista', [MateriaAdminController::class, 'index']);
        Route::post('/materias', [MateriaAdminController::class, 'store']);
        Route::put('/materias/{id}', [MateriaAdminController::class, 'update']);
        Route::delete('/materias/{id}', [MateriaAdminController::class, 'destroy']);
    });
});
