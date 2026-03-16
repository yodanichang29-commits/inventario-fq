<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $fillable = ['nombre', 'notas', 'activo'];

    protected $casts = [
        'activo' => 'boolean',
    ];

    // Scope para clientes activos
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }
}
