<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Http\Requests\StoreClienteRequest;
use Illuminate\Http\JsonResponse;

class ClienteController extends Controller
{
    /**
     * Equivalente a @GetMapping - Lista todos los clientes
     */
    public function index(): JsonResponse
    {
        // En un proyecto real con muchos datos, usarías Cliente::paginate(15);
        $clientes = Cliente::all(); 
        
        return response()->json($clientes, 200);
    }

    /**
     * Equivalente a @PostMapping - Crea un cliente
     */
    public function store(StoreClienteRequest $request): JsonResponse
    {
        // 1. request->validated() nos da el array de datos ya limpios y seguros
        // 2. Cliente::create() hace el INSERT en la base de datos mágicamente
        $cliente = Cliente::create($request->validated());

        return response()->json([
            'mensaje' => 'Cliente creado exitosamente',
            'data'    => $cliente
        ], 201);
    }

    /**
     * Equivalente a @GetMapping("/{id}") - Trae un cliente por ID
     */
    public function show($id): JsonResponse
    {
        // findOrFail es maravilloso: si el ID no existe en la BD, 
        // lanza automáticamente un Error 404 Not Found. ¡Adiós a los if manuales!
        $cliente = Cliente::findOrFail($id);

        return response()->json($cliente, 200);
    }
}