<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anuncio extends Model
{
    use HasFactory;

    protected $table = 'anuncios';

    protected $fillable = [
        'titulo',
        'contenido',
        'fecha_publicacion',
        'activo',
        'creado_por',
    ];

    protected $casts = [
        'fecha_publicacion' => 'date',
        'activo' => 'boolean',
    ];

    // Relaciones

    public function creador()
    {
        return $this->belongsTo(Usuario::class, 'creado_por');
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopeRecientes($query)
    {
        return $query->orderBy('fecha_publicacion', 'desc');
    }

    public function scopePublicados($query)
    {
        return $query->where('fecha_publicacion', '<=', now())
                     ->where('activo', true);
    }
}