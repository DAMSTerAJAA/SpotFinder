<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePlaceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:2000'],
            'address' => ['required', 'string', 'max:255'],
            'area' => ['nullable', 'string', 'max:120'],
            'price_min' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'price_max' => ['nullable', 'integer', 'min:0', 'max:100000000', 'gte:price_min'],
            'opening_hours' => ['nullable', 'string', 'max:120'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => [Rule::in(['available', 'unavailable', 'unknown'])],
        ];
    }

    public function messages(): array
    {
        return [
            'price_max.gte' => 'Harga maksimum tidak boleh lebih kecil dari harga minimum.',
            'category_id.exists' => 'Kategori tidak ditemukan.',
        ];
    }
}
