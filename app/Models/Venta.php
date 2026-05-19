<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'numero_factura',
        'total',
        'metodo_pago',
        'estado'
    ];

    // Una venta pertenece a un cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    // ⚠️ ESTE ES EL MÉTODO QUE TE FALTA (Una venta tiene muchos detalles)
    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class);
    }
}