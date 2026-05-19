<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // <-- ¡ESTA ES LA LÍNEA QUE FALTA!
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'dni',
        'name',
        'last_name',
        'email',
        'phone',
    ];

    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }
}
