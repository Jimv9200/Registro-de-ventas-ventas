<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVentaRequest;
use App\Services\VentaService;
use Illuminate\Http\JsonResponse;

class VentaController extends Controller
{
    protected VentaService $ventaService;

    // Inyección de dependencias al estilo Java/Laravel
    public function __construct(VentaService $ventaService)
    {
        $this->ventaService = $ventaService;
    }

    public function store(StoreVentaRequest $request): JsonResponse
    {
        // 1. Extraemos los datos validados
        $datosValidados = $request->validated();

        // 2. Le pasamos el paquete completo al servicio para que haga el trabajo sucio
        $ventaGuardada = $this->ventaService->crearVenta($datosValidados);

        // 3. Devolvemos el 201 Created
        return response()->json([
            'mensaje' => '¡Venta registrada exitosamente!',
            'data'    => $ventaGuardada
        ], 201);
    }
}