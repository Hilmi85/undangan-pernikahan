<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInvitationMediaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, ValidationRule|string>>
     */
    public function rules(): array
    {
        return [
            'image' => [
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:'.config('invitation-media.max_upload_kilobytes', 5120),
                Rule::dimensions()
                    ->maxWidth((int) config('invitation-media.max_width', 6000))
                    ->maxHeight((int) config('invitation-media.max_height', 6000)),
            ],
            'alt_text' => ['required', 'string', 'max:255'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'image.required' => 'Pilih foto yang akan diunggah.',
            'image.image' => 'File yang diunggah harus berupa gambar yang valid.',
            'image.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran setiap foto maksimal 5 MB.',
            'image.dimensions' => 'Dimensi foto maksimal 6000 × 6000 piksel.',
            'alt_text.required' => 'Tulis deskripsi singkat untuk foto agar dapat dipahami pembaca layar.',
            'alt_text.max' => 'Deskripsi foto maksimal 255 karakter.',
        ];
    }
}
