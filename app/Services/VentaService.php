<?php

namespace App\Services;

use App\Models\Venta;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VentaService
{
    public function crearVenta(array $datos)
    {
        // DB::transaction asegura que si falla algo adentro, NADA se guarda en MySQL
        return DB::transaction(function () use ($datos) {
            
            $totalVenta = 0;
            $detallesPreparados = [];

            // 1. Calcular totales y preparar detalles
            foreach ($datos['detalles'] as $detalle) {
                
                // ⚠️ AQUÍ ESTÁ EL TRUCO: Por ahora "simularemos" que fuimos a Java a traer el precio
                // En el siguiente paso reemplazaremos esto con la petición real (Http::get)
                $precioSimulado = 150000; 
                $nombreSimulado = "Producto " . $detalle['producto_code'];

                $subtotal = $precioSimulado * $detalle['cantidad'];
                $totalVenta += $subtotal;

                // Armamos el arreglo para guardarlo más adelante
                $detallesPreparados[] = [
                    'producto_code'   => $detalle['producto_code'],
                    'nombre_producto' => $nombreSimulado,
                    'cantidad'        => $detalle['cantidad'],
                    'precio_unitario' => $precioSimulado,
                    'subtotal'        => $subtotal,
                ];
            }

            // 2. Insertar la cabecera de la venta (Tabla: ventas)
            $venta = Venta::create([
                'cliente_id'     => $datos['cliente_id'],
                'numero_factura' => 'FAC-' . strtoupper(Str::random(6)), // Genera ej: FAC-A8F9T2
                'total'          => $totalVenta,
                'metodo_pago'    => $datos['metodo_pago'],
                'estado'         => 'Completada'
            ]);

            // 3. Insertar los detalles mágicamente usando la relación (Tabla: detalle_ventas)
            // createMany hace un "bulk insert" súper optimizado
            $venta->detalles()->createMany($detallesPreparados);

            // 4. Recargar el objeto venta para que el JSON de respuesta devuelva todo
            $venta->load('detalles', 'cliente');

            return $venta;
        });
    }
}