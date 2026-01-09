<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Usuario extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'email',
        'password',
        'estado',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'estado' => 'boolean',
    ];

    // Relaciones
    public function roles()
    {
        return $this->belongsToMany(Rol::class, 'usuario_rol', 'usuario_id', 'rol_id');
    }

    public function profesor()
    {
        return $this->hasOne(Profesor::class, 'usuario_id');
    }

    public function alumno()
    {
        return $this->hasOne(Alumno::class, 'usuario_id');
    }

    // Helper methods
    public function hasRole($roleName)
    {
        return $this->roles()->where('nombre', $roleName)->exists();
    }

    public function isProfesor()
    {
        return $this->hasRole('Profesor');
    }

    public function isAlumno()
    {
        return $this->hasRole('Alumno');
    }

    public function isAdmin()
    {
        return $this->hasRole('Administrador');
    }
}
