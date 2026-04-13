<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDiscountRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => ['required', 'exists:products,id'],
            'name' => ['required', 'string'],
            'percent' => ['nullable', 'numeric', 'min:0', 'max:100', 'required_without:sum'],
            'sum'     => ['nullable', 'numeric', 'min:0', 'required_without:percent'],
            'from' => ['nullable', 'date'],
            'to'   => ['nullable', 'date', 'after_or_equal:from'],
        ];
    }
}
