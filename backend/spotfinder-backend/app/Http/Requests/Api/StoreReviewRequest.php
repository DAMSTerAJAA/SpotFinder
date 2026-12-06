<?php

namespace App\Http\Requests\Api;

use App\Models\RatingAspect;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/**
 * Pengguna boleh memilih aspek mana yang dinilai (AGENTS.md §4),
 * tetapi wajib menilai minimal satu aspek.
 */
class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && ! $this->user()->isBlocked();
    }

    public function rules(): array
    {
        $rules = [
            'comment' => ['nullable', 'string', 'min:10', 'max:2000'],
            // Foto review: opsional, maksimal 1 MB (1024 KB).
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
            // Komponen form tambahan: Spinner waktu kunjungan & CheckBox "akan datang lagi".
            'visit_time' => ['nullable', 'string', 'in:pagi,siang,sore,malam'],
            'would_return' => ['nullable', 'boolean'],
            'ratings' => ['required', 'array', 'min:1'],
            'pros' => ['nullable', 'array', 'max:5'],
            'pros.*' => ['nullable', 'string', 'max:255'],
            'cons' => ['nullable', 'array', 'max:5'],
            'cons.*' => ['nullable', 'string', 'max:255'],
        ];

        foreach (RatingAspect::query()->active()->pluck('key') as $key) {
            $rules["ratings.{$key}"] = ['nullable', 'integer', 'between:1,5'];
        }

        return $rules;
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $ratings = $this->input('ratings', []);

                if (! is_array($ratings) || $ratings === []) {
                    $validator->errors()->add('ratings', 'Pilih minimal satu aspek untuk dinilai.');
                    return;
                }

                // Hanya key aspek aktif yang dihitung; key asing ditolak.
                $validKeys = RatingAspect::query()->active()->pluck('key')->all();
                $unknown = array_diff(array_keys($ratings), $validKeys);
                if ($unknown !== []) {
                    $validator->errors()->add('ratings', 'Aspek rating tidak dikenal: ' . implode(', ', $unknown));
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'ratings.required' => 'Pilih minimal satu aspek untuk dinilai.',
            'ratings.min' => 'Pilih minimal satu aspek untuk dinilai.',
            'photo.image' => 'Foto harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 1 MB.',
            'photo.uploaded' => 'Foto gagal diunggah (maksimal 1 MB dan PHP upload aktif).',
        ];
    }
}
