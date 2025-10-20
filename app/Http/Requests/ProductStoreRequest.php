<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductStoreRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|min:5',
            'description' => 'required|min:10',
            'price' => 'required|decimal:2',
            'stock' => 'required|min:0|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre es requerido.',
            'name.min' => 'El nombre debe tener minimamente 5 caracteres.',
            'description.required' => 'La descripcion es requerida.',
            'description.min' => 'La descripcion debe tener minimamente 10 caracteres.',
            'price.required' => 'El precio es requerido.',
            'price.decimal' => 'El precio debe ser decimal.',
            'stock.required' => 'El stock es requerido.',
            'stock.integer' => 'El stock debe ser un entero.',
            'stock.min' => 'El stock debe ser positivo.',
        ];
    }
}
