<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // unique:tabla,columna -> ¡Laravel va a la BD y verifica que la cédula no exista!
            'dni' => ['required', 'string', 'max:20', 'unique:clientes,dni'],
            'name'    => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email'     => ['nullable', 'email'],
            'phone'  => ['nullable', 'string', 'max:20'],
        ];
    }
    
    public function messages(): array
    {
        return [
            'dni.unique' => 'Ya existe un cliente registrado con este documento.',
        ];
    }
}