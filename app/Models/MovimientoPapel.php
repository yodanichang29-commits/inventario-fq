<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovimientoPapel extends Model
{
    protected $table = 'movimientos_papel';
    
    protected $fillable = ['producto_papel_id','tipo','cantidad_cajas','motivo','usuario'];

    public function producto()
    {
        return $this->belongsTo(ProductoPapel::class, 'producto_papel_id');
    }
}
