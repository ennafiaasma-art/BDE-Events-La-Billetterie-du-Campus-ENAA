<?php

namespace App\Http\Requests\Api\Evenement;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreEvenementRequest extends FormRequest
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
            'titre' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'date' => ['required', 'date'],
            'heure' => ['required', 'string', 'max:20'],
            'lieu' => ['required', 'string', 'max:255'],
            'prix' => ['required', 'numeric', 'min:0'],
            'capacite_max' => ['required', 'integer', 'min:1'],
        ];
    }
}
