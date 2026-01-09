<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AlumnoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->whenLoaded('usuario', $this->usuario->nombre),
            'email' => $this->whenLoaded('usuario', $this->usuario->email),
            'carrera' => new CarreraResource($this->whenLoaded('carrera')),
            'semestre' => $this->semestre,
        ];
    }
}
