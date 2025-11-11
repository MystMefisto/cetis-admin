<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    use HasFactory;

    protected $table = 'grupos';

    protected $fillable = [
        'nombre',
        'semestre',
        'especialidad',
        'turno',
    ];

    // Relaciones
    
    public function horarios()
    {
        return $this->hasMany(Horario::class, 'grupo_id');
    }

    public function scopeTurnoMatutino($query)
    {
        return $query->where('turno', 'matutino');
    }

    public function scopeTurnoVespertino($query)
    {
        return $query->where('turno', 'vespertino');
    }

    public function scopePorSemestre($query, $semestre)
    {
        return $query->where('semestre', $semestre);
    }
}