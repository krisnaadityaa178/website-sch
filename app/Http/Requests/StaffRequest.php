<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StaffRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'nip' => 'nullable|string|max:50',
            'position' => 'required|string|max:255',
            'subject' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'education' => 'nullable|string',
            'type' => 'required|in:teaching_staff,educational_staff',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ];

        if ($this->isMethod('post')) {
            $rules['photo'] = 'required|image|mimes:jpeg,png,jpg,webp|max:1024';
        } else {
            $rules['photo'] = 'nullable|image|mimes:jpeg,png,jpg,webp|max:1024';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi',
            'position.required' => 'Jabatan wajib diisi',
            'type.required' => 'Tipe staff wajib dipilih',
            'photo.required' => 'Foto wajib diunggah',
            'photo.image' => 'File harus berupa gambar',
            'photo.max' => 'Ukuran foto maksimal 1MB',
        ];
    }
}