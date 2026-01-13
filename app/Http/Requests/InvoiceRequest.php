<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InvoiceRequest extends FormRequest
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
            'serie_id' => 'nullable',
            'entity_id' => 'nullable',
            'type' => 'required|string',
            'currency' => 'required|string',
            'exchange_rate' => 'nullable|numeric|gt:0',
            'subtotal' => 'required|numeric|gt:0',
            'discount' => 'nullable|numeric|gte:0',
            'base' => 'required|numeric|gt:0',
            'total' => 'required|numeric|gt:0',
            'notes' => 'nullable|string|max:255',

            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.total_price' => 'required|numeric|min:0',
            'items.*.original_currency' => 'required|string',
            'items.*.original_unit_price' => 'required|numeric|min:0',
            'items.*.original_total_price' => 'required|numeric|min:0',
        ];
    }
}
