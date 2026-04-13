<?php


namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('role:create');
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|unique:roles,name',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Role nomi kiritilishi shart.',
            'name.unique' => 'Bu role allaqachon mavjud.',
        ];
    }
}
