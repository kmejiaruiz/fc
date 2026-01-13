<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SerieRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'prefix' => ['required', 'string', 'max:3', 'unique:series,prefix,'.$this->id.',id,company_id,'.auth()->user()->company_id],
        ];
    }

    public function messages(): array
    {
        return [
            'prefix.unique' => 'Este prefijo ya está en uso para otra serie.',
        ];
    }
}
