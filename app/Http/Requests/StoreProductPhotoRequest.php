<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductPhotoRequest extends FormRequest
{

    public function authorize(): bool
    {
        return request()->user()->can('product:create');
    }

    public function rules(): array
    {
        return [
            'photos.*' => 'required|mimes:jpeg,jpg,png|max:1000',
        ];
    }
}
