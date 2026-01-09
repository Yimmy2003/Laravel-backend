<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfesorResource extends JsonResource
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
            'titulo' => $this->titulo,
            'especialidad' => $this->especialidad,
        ];
    }
}
