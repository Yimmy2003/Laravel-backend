<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InscripcionResource extends JsonResource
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
            'horario' => new HorarioResource($this->whenLoaded('horario')),
            'fecha_inscripcion' => $this->fecha_inscripcion->format('Y-m-d H:i:s'),
        ];
    }
}
