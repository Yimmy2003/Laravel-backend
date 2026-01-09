<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    use HasFactory;

    protected $table = 'horarios';
    public $timestamps = false;

    protected $fillable = [
        'materia_id',
        'paralelo_id',
        'profesor_id',
        'periodo_id',
        'dia',
        'hora_inicio',
        'hora_fin',
        'aula',
        'cupo_maximo',
    ];

    protected $casts = [
        'hora_inicio' => 'datetime:H:i',
        'hora_fin' => 'datetime:H:i',
    ];

    // Relaciones
    public function materia()
    {
        return $this->belongsTo(Materia::class, 'materia_id');
    }

    public function paralelo()
    {
        return $this->belongsTo(Paralelo::class, 'paralelo_id');
    }

    public function profesor()
    {
        return $this->belongsTo(Profesor::class, 'profesor_id');
    }

    public function periodo()
    {
        return $this->belongsTo(Periodo::class, 'periodo_id');
    }

    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class, 'horario_id');
    }

    public function alumnos()
    {
        return $this->belongsToMany(Alumno::class, 'inscripciones', 'horario_id', 'alumno_id')
            ->withPivot('fecha_inscripcion');
    }

    // Scopes
    public function scopePorPeriodo($query, $periodoId)
    {
        return $query->where('periodo_id', $periodoId);
    }

    public function scopePorDia($query, $dia)
    {
        return $query->where('dia', $dia);
    }
}
