<?php

namespace App\Http\Requests\Api\Reservation;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true ;
    }

    public function rules(): array
    {
        return [
            'evenement_id' => ['sometimes', 'integer', 'exists:evenements,id'],
            'quantite' => ['sometimes', 'integer', 'min:1', 'max:5'],
        ];
    }

    public function messages(): array
    {
        return [
            'evenement_id.exists' => "L'événement sélectionné n'existe pas.",
            'quantite.min' => 'La quantité doit être au moins 1.',
            'quantite.max' => 'Vous ne pouvez pas réserver plus de 5 places à la fois.',
        ];
    }
}