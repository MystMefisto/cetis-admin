<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contenido extends Model
{
    use HasFactory;

    protected $table = 'contenido';
    
    // Solo usamos updated_at, no created_at
    const UPDATED_AT = 'updated_at';
    const CREATED_AT = null;

    protected $fillable = [
        'seccion',
        'contenido',
        'actualizado_por',
    ];

    protected $dates = [
        'updated_at',
    ];

    // Relaciones
    public function actualizador()
    {
        return $this->belongsTo(Usuario::class, 'actualizado_por');
    }

    // Scopes útiles
    public function scopePorSeccion($query, $seccion)
    {
        return $query->where('seccion', $seccion);
    }

    // Métodos helper para obtener secciones específicas
    public static function mision()
    {
        return self::where('seccion', 'mision')->first();
    }

    public static function vision()
    {
        return self::where('seccion', 'vision')->first();
    }

    public static function contacto()
    {
        return self::where('seccion', 'contacto')->first();
    }
}