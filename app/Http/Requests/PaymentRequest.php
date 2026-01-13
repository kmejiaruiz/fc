<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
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
            'invoice_id' => 'required|exists:invoices,id',
            'original_currency' => 'required|string',
            'original_amount' => 'required|numeric|gt:0',
            'currency' => 'required|string',
            'amount' => 'required|numeric|gt:0',
            'exchange_rate' => 'nullable|numeric|gte:0',
            'method' => 'required|string',
            'bank_account_id' => 'nullable|exists:bank_accounts,id',
            'reference' => 'nullable|string',
        ];
    }
}
