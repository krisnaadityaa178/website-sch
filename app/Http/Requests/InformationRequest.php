<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class InformationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        if ($this->title && !$this->slug) {
            $this->merge([
                'slug' => Str::slug($this->title),
            ]);
        }
    }

    public function rules(): array
    {
        $rules = [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:information,slug,' . $this->route('information'),
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'category' => 'required|string|max:100',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'published_at' => 'nullable|date',
        ];

        if ($this->isMethod('post')) {
            $rules['featured_image'] = 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048';
        } else {
            $rules['featured_image'] = 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul wajib diisi',
            'slug.unique' => 'Slug sudah digunakan',
            'content.required' => 'Konten wajib diisi',
            'category.required' => 'Kategori wajib dipilih',
            'featured_image.image' => 'File harus berupa gambar',
            'featured_image.max' => 'Ukuran gambar maksimal 2MB',
        ];
    }
}
