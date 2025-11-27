<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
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
        $productId = $this->route('product') ? $this->route('product')->id : null;

        return [
            'name' => [
                'required',
                'string',
                'min:3',
                'max:255',
            ],
            'sku' => [
                'required',
                'string',
                'min:3',
                'max:100',
                'regex:/^[A-Z0-9\-]+$/', // Solo mayúsculas, números y guiones
                Rule::unique('products', 'sku')->ignore($productId),
            ],
            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'price' => [
                'required',
                'numeric',
                'gt:0', // Greater than 0
                'max:999999.99',
            ],
            'stock' => [
                'required',
                'integer',
                'min:0',
                'max:999999',
            ],
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],
            'supplier_id' => [
                'required',
                'integer',
                'exists:suppliers,id',
            ],
            'active' => [
                'boolean',
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del producto es obligatorio.',
            'name.min' => 'El nombre debe tener al menos :min caracteres.',
            'name.max' => 'El nombre no puede exceder :max caracteres.',
            'sku.required' => 'El código SKU es obligatorio.',
            'sku.unique' => 'Este código SKU ya está registrado.',
            'sku.regex' => 'El SKU solo puede contener letras mayúsculas, números y guiones.',
            'description.max' => 'La descripción no puede exceder :max caracteres.',
            'price.required' => 'El precio es obligatorio.',
            'price.numeric' => 'El precio debe ser un número válido.',
            'price.gt' => 'El precio debe ser mayor a 0.',
            'price.max' => 'El precio no puede exceder :max.',
            'stock.required' => 'El stock es obligatorio.',
            'stock.integer' => 'El stock debe ser un número entero.',
            'stock.min' => 'El stock no puede ser negativo.',
            'stock.max' => 'El stock no puede exceder :max unidades.',
            'category_id.required' => 'Debe seleccionar una categoría.',
            'category_id.exists' => 'La categoría seleccionada no existe.',
            'supplier_id.required' => 'Debe seleccionar un proveedor.',
            'supplier_id.exists' => 'El proveedor seleccionado no existe.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'name' => 'nombre del producto',
            'sku' => 'código SKU',
            'description' => 'descripción',
            'price' => 'precio',
            'stock' => 'stock',
            'category_id' => 'categoría',
            'supplier_id' => 'proveedor',
            'active' => 'estado',
        ];
    }
}