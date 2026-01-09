<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HorarioResource extends JsonResource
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
            'materia' => new MateriaResource($this->whenLoaded('materia')),
            'profesor' => new ProfesorResource($this->whenLoaded('profesor')),
            'periodo' => new PeriodoResource($this->whenLoaded('periodo')),
            'dia' => $this->dia,
            'hora_inicio' => $this->hora_inicio,
            'hora_fin' => $this->hora_fin,
            'inscripciones_count' => $this->when(isset($this->inscripciones_count), $this->inscripciones_count),
        ];
    }
}
