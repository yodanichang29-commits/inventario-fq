<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = [
        'codigo','nombre','proveedor','categoria',
        'stock_kg','stock_min_kg','precio_kg','ubicacion','notas'
    ];

    public function movimientos()
    {
        return $this->hasMany(Movimiento::class);
    }

    // ¿Está por debajo del mínimo?
public function getIsLowStockAttribute(): bool
{
    return $this->stock_min_kg > 0 && $this->stock_kg <= $this->stock_min_kg;
}

// Alcance para consultar los que están bajos
public function scopeLowStock($q)
{
    return $q->where('stock_min_kg', '>', 0)
             ->whereColumn('stock_kg', '<=', 'stock_min_kg');
}

}
