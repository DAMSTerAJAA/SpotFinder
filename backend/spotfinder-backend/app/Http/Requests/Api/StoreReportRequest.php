<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && ! $this->user()->isBlocked();
    }

    public function rules(): array
    {
        return [
            'reason' => ['required', Rule::in(['spam', 'abuse', 'off_topic', 'personal_info', 'other'])],
            'details' => ['nullable', 'string', 'max:500'],
        ];
    }
}
