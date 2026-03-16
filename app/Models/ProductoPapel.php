<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductoPapel extends Model
{
    protected $table = 'productos_papel';
    
    protected $fillable = [
        'codigo','nombre','proveedor','categoria',
        'stock_cajas','stock_min_cajas','precio_caja','ubicacion','notas'
    ];

    public function movimientos()
    {
        return $this->hasMany(MovimientoPapel::class, 'producto_papel_id');
    }

    // ¿Está por debajo del mínimo?
    public function getIsLowStockAttribute(): bool
    {
        return $this->stock_min_cajas > 0 && $this->stock_cajas <= $this->stock_min_cajas;
    }

    // Alcance para consultar los que están bajos
    public function scopeLowStock($q)
    {
        return $q->where('stock_min_cajas', '>', 0)
                 ->whereColumn('stock_cajas', '<=', 'stock_min_cajas');
    }
}
