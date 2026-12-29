<?php

namespace App\Http\Requests\Api\Evenement;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateEvenementRequest extends FormRequest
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
            'titre' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'date' => ['sometimes', 'required', 'date'],
            'heure' => ['sometimes', 'required', 'string', 'max:20'],
            'lieu' => ['sometimes', 'required', 'string', 'max:255'],
            'prix' => ['sometimes', 'required', 'numeric', 'min:0'],
            'capacite_max' => ['sometimes', 'required', 'integer', 'min:1'],
        ];
    }
}
