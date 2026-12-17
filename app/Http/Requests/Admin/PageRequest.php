<?php

namespace App\Http\Requests\Admin;

use App\Models\Page;
use App\Support\Slug;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $page = $this->route('page');
        $ignoreId = $page instanceof Page ? $page->id : null;

        if (blank($this->input('slug'))) {
            $this->merge([
                'slug' => Slug::unique((string) $this->input('title'), Page::class, $ignoreId),
            ]);
        } else {
            $this->merge([
                'slug' => Str::lower(trim((string) $this->input('slug'))),
            ]);
        }

        $this->merge(['is_published' => $this->boolean('is_published')]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('pages', 'slug')->ignore($this->route('page'))],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'body' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'person_name' => ['nullable', 'string', 'max:255'],
            'person_position' => ['nullable', 'string', 'max:255'],
            'is_published' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul halaman wajib diisi.',
            'slug.unique' => 'Slug sudah digunakan, gunakan slug lain.',
            'slug.alpha_dash' => 'Slug hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'body.required' => 'Isi halaman wajib diisi.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
