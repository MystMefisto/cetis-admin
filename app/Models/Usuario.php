<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'usuarios';

    protected $fillable = [
        'nombre_completo',
        'email',
        'password',
        'rol',
        'estatus',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relaciones
    
    public function solicitudesValidadas()
    {
        return $this->hasMany(Solicitud::class, 'validado_por');
    }

    public function anuncios()
    {
        return $this->hasMany(Anuncio::class, 'creado_por');
    }

    public function contenidosActualizados()
    {
        return $this->hasMany(Contenido::class, 'actualizado_por');
    }

    public function scopeAdministradores($query)
    {
        return $query->where('rol', 'administrador');
    }

    public function scopeProfesores($query)
    {
        return $query->where('rol', 'profesor');
    }

    public function scopeAlumnos($query)
    {
        return $query->where('rol', 'alumno');
    }

    public function scopeActivos($query)
    {
        return $query->where('estatus', 'activo');
    }

    public function esAdministrador()
    {
        return $this->rol === 'administrador';
    }

    public function esProfesor()
    {
        return $this->rol === 'profesor';
    }

    public function esAlumno()
    {
        return $this->rol === 'alumno';
    }

    public function estaActivo()
    {
        return $this->estatus === 'activo';
    }
}