<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserPaymentCardsRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'payment_card_type_id' => ['required', 'integer', 'exists:user_card_types,id'],
            'name' => ['nullable', 'string'],
            'number' => ['required', 'string'],
            'exp_date' => ['required', 'string'],
            'holder_name' => ['required', 'string'],
        ];
    }
}
