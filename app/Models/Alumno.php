<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    use HasFactory;

    protected $table = 'alumnos';
    public $timestamps = false;

    protected $fillable = [
        'usuario_id',
        'carrera_id',
        'semestre',
    ];

    protected $casts = [
        'semestre' => 'integer',
    ];

    // Relaciones
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function carrera()
    {
        return $this->belongsTo(Carrera::class, 'carrera_id');
    }

    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class, 'alumno_id');
    }

    public function horarios()
    {
        return $this->belongsToMany(Horario::class, 'inscripciones', 'alumno_id', 'horario_id')
            ->withPivot('fecha_inscripcion');
    }
}
