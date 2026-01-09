<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profesor extends Model
{
    use HasFactory;

    protected $table = 'profesores';
    public $timestamps = false;

    protected $fillable = [
        'usuario_id',
        'carrera_id',
        'titulo',
        'especialidad',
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

    public function horarios()
    {
        return $this->hasMany(Horario::class, 'profesor_id');
    }
}
