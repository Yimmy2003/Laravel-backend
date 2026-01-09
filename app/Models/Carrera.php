<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrera extends Model
{
    use HasFactory;

    protected $table = 'carreras';
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    // Relaciones
    public function materias()
    {
        return $this->hasMany(Materia::class, 'carrera_id');
    }

    public function alumnos()
    {
        return $this->hasMany(Alumno::class, 'carrera_id');
    }
}
