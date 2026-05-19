<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleVenta extends Model
{
    use HasFactory;

    protected $fillable = [
        'venta_id',
        'producto_code',
        'nombre_producto',
        'cantidad',
        'precio_unitario',
        'subtotal'
    ];


    //un detalle pertenece a una venta
    public function venta()
    {        
        return $this->belongsTo(Venta::class);
    }
}
