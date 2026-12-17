<?php

namespace App\Http\Requests\Admin;

use App\Models\Post;
use App\Support\Slug;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $post = $this->route('post');
        $ignoreId = $post instanceof Post ? $post->id : null;

        if (blank($this->input('slug'))) {
            $this->merge([
                'slug' => Slug::unique((string) $this->input('title'), Post::class, $ignoreId),
            ]);
        } else {
            $this->merge([
                'slug' => Str::lower(trim((string) $this->input('slug'))),
            ]);
        }

        if ($this->input('status') === 'terbit' && blank($this->input('published_at'))) {
            $this->merge(['published_at' => now()]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('posts', 'slug')->ignore($this->route('post'))],
            'category' => ['required', 'string', 'max:50'],
            'type' => ['required', Rule::in(['berita', 'pengumuman'])],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'body' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'status' => ['required', Rule::in(['draf', 'terbit', 'arsip'])],
            'published_at' => ['nullable', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul berita wajib diisi.',
            'slug.required' => 'Slug wajib diisi.',
            'slug.unique' => 'Slug sudah digunakan, gunakan slug lain.',
            'slug.alpha_dash' => 'Slug hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'category.required' => 'Kategori wajib diisi.',
            'body.required' => 'Isi berita wajib diisi.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'published_at.date' => 'Tanggal terbit tidak valid.',
        ];
    }
}
