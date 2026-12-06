<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreFacilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        $id = $this->route('facility')?->id;

        return [
            'name' => ['required', 'string', 'max:80', 'unique:facilities,name,' . $id],
            'icon' => ['nullable', 'string', 'max:40'],
        ];
    }
}
