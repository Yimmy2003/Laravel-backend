<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EsProfesor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $usuario = $request->user();

        if (!$usuario || !$usuario->isProfesor()) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permiso para acceder a este recurso. Se requiere ser profesor.',
            ], 403);
        }

        return $next($request);
    }
}
