<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AchievementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'study_program_id' => ['nullable', 'integer', Rule::exists('study_programs', 'id')],
            'student_name' => ['required', 'string', 'max:255'],
            'competition_name' => ['required', 'string', 'max:255'],
            'level' => ['required', Rule::in(['Internasional', 'Nasional', 'Regional', 'Provinsi'])],
            'award' => ['required', 'string', 'max:50'],
            'year' => ['required', 'integer', 'between:2000,2100'],
            'certificate' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'student_name.required' => 'Nama mahasiswa wajib diisi.',
            'competition_name.required' => 'Nama kompetisi wajib diisi.',
            'level.in' => 'Tingkat kompetisi tidak valid.',
            'award.required' => 'Peringkat atau penghargaan wajib diisi.',
            'year.between' => 'Tahun tidak valid.',
            'certificate.mimes' => 'Sertifikat harus berupa gambar atau PDF.',
            'certificate.max' => 'Ukuran sertifikat maksimal 4 MB.',
        ];
    }
}
