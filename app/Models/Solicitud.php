<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Solicitud extends Model
{
    use HasFactory;

    protected $table = 'solicitudes';

    protected $fillable = [
        'nombre_completo',
        'email',
        'telefono',
        'semestre',
        'especialidad',
        'turno',
        'estatus',
        'validado_por'
    ];

    // AGREGAR ESTO PARA MANEJAR TIMESTAMPS NULL
    protected $dates = [
        'created_at',
        'updated_at'
    ];

    /**
     * Boot method para establecer valores por defecto
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (is_null($model->created_at)) {
                $model->created_at = now();
            }
        });

        static::updating(function ($model) {
            if (is_null($model->updated_at)) {
                $model->updated_at = now();
            }
        });
    }

    /**
     * Relación con el usuario que validó la solicitud
     */
    public function validador()
    {
        return $this->belongsTo(Usuario::class, 'validado_por');
    }

    /**
     * FORZAR el nombre del parámetro de ruta
     */
    public function getRouteKeyName()
    {
        return 'id';
    }

    /**
     * Resolver el binding de ruta explícitamente
     */
    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where('id', $value)->firstOrFail();
    }
}