<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderRequest extends FormRequest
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
     */
    public function rules(): array
    {
        $orderId = $this->route('order') ? $this->route('order')->id : null;

        return [
            'order_number' => [
                'required',
                'string',
                'min:3',
                'max:50',
                'regex:/^[A-Z0-9\-]+$/',
                Rule::unique('orders', 'order_number')->ignore($orderId),
            ],
            'customer_id' => [
                'required',
                'integer',
                'exists:customers,id',
            ],
            'product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],
            'quantity' => [
                'required',
                'integer',
                'gt:0',
                'max:10000',
            ],
            'unit_price' => [
                'required',
                'numeric',
                'gt:0',
                'max:999999.99',
            ],
            'total' => [
                'required',
                'numeric',
                'gt:0',
                'max:999999.99',
            ],
            'status' => [
                'required',
                'string',
                Rule::in(['pending', 'processing', 'completed', 'cancelled']),
            ],
            'order_date' => [
                'required',
                'date',
                'before_or_equal:today', // Puede ser hoy o antes
                'after:2020-01-01', // Debe ser después de 2020
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'order_number.required' => 'El número de pedido es obligatorio.',
            'order_number.unique' => 'Este número de pedido ya existe.',
            'order_number.regex' => 'El número de pedido solo puede contener letras mayúsculas, números y guiones.',
            'customer_id.required' => 'Debe seleccionar un cliente.',
            'customer_id.exists' => 'El cliente seleccionado no existe.',
            'product_id.required' => 'Debe seleccionar un producto.',
            'product_id.exists' => 'El producto seleccionado no existe.',
            'quantity.required' => 'La cantidad es obligatoria.',
            'quantity.integer' => 'La cantidad debe ser un número entero.',
            'quantity.gt' => 'La cantidad debe ser mayor a 0.',
            'quantity.max' => 'La cantidad no puede exceder :max unidades.',
            'unit_price.required' => 'El precio unitario es obligatorio.',
            'unit_price.numeric' => 'El precio unitario debe ser un número válido.',
            'unit_price.gt' => 'El precio unitario debe ser mayor a 0.',
            'total.required' => 'El total es obligatorio.',
            'total.numeric' => 'El total debe ser un número válido.',
            'total.gt' => 'El total debe ser mayor a 0.',
            'status.required' => 'El estado es obligatorio.',
            'status.in' => 'El estado seleccionado no es válido.',
            'order_date.required' => 'La fecha del pedido es obligatoria.',
            'order_date.date' => 'La fecha del pedido debe ser una fecha válida.',
            'order_date.before_or_equal' => 'La fecha del pedido no puede ser futura.',
            'order_date.after' => 'La fecha del pedido debe ser posterior a 2020.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'order_number' => 'número de pedido',
            'customer_id' => 'cliente',
            'product_id' => 'producto',
            'quantity' => 'cantidad',
            'unit_price' => 'precio unitario',
            'total' => 'total',
            'status' => 'estado',
            'order_date' => 'fecha del pedido',
        ];
    }
}