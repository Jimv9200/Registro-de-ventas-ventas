<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreVentaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'cliente_id'        => ['required', 'integer', 'exists:clientes,id'],
            //Datos de cabecera de venta
            'metodo_pago' => ['required', 'string', 'in:efectivo,tarjeta,transferencia'],
            //Validar array de objestos
            'detalles' => ['required', 'array', 'min:1'],
            'detalles.*.producto_code' => ['required', 'string'],
            'detalles.*.cantidad' => ['required', 'integer', 'min:1'],
           
        ];
    }

    public function messages(): array
    {
        return [
            'detalles.required' => 'La venta debe tener al menos un producto.',
            'detalles.*.producto_code.required' => 'El código del producto es obligatorio.',
            'detalles.*.cantidad.min' => 'La cantidad de cada producto debe ser al menos 1.',
            'metodo_pago.in' => 'El método de pago no es válido.',
        ];
    }

    
   
}
