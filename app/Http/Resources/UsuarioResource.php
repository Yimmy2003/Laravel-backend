<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UsuarioResource extends JsonResource
{
    public function toArray($request)
    {
        $data = [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'email' => $this->email,
            // AQUÍ ESTÁ LA MAGIA:
            // Obtenemos el primer rol de la colección y sacamos su nombre.
            // Si no tiene rol, devolvemos null.
            'rol' => $this->roles->first() ? $this->roles->first()->nombre : null,
            'estado' => $this->estado,
        ];

        // Si es profesor, incluir carrera_id
        if ($this->profesor) {
            $data['carrera_id'] = $this->profesor->carrera_id;
        }

        // Si es alumno, incluir carrera_id
        if ($this->alumno) {
            $data['carrera_id'] = $this->alumno->carrera_id;
        }

        return $data;
    }
}