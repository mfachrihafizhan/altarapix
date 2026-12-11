<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePhotoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'airline' => ['required', 'string', 'max:100'],
            'aircraft' => ['nullable', 'string', 'max:100'],
            'airport' => ['nullable', 'string', 'max:100'],
            'registration' => ['nullable', 'string', 'max:32'],
            'taken_at' => ['nullable', 'date'],
            'is_virtual' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'image.required' => 'Foto wajib diunggah.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format harus .jpg, .jpeg, atau .png.',
            'image.max' => 'Ukuran maksimal 5MB.',
            'airline.required' => 'Nama maskapai wajib diisi.',
        ];
    }
}
