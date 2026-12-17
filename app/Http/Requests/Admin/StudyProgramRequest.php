<?php

namespace App\Http\Requests\Admin;

use App\Models\StudyProgram;
use App\Support\Slug;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $program = $this->route('study_program');
        $ignoreId = $program instanceof StudyProgram ? $program->id : null;

        if (blank($this->input('slug'))) {
            $this->merge([
                'slug' => Slug::unique((string) $this->input('name'), StudyProgram::class, $ignoreId),
            ]);
        } else {
            $this->merge([
                'slug' => Str::lower(trim((string) $this->input('slug'))),
            ]);
        }

        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('study_programs', 'slug')->ignore($this->route('study_program'))],
            'name' => ['required', 'string', 'max:255'],
            'department' => ['required', 'string', 'max:255'],
            'level' => ['required', Rule::in(['D3', 'D4'])],
            'degree' => ['required', 'string', 'max:20'],
            'duration' => ['required', 'string', 'max:30'],
            'accreditation' => ['required', 'string', 'max:50'],
            'description' => ['required', 'string'],
            'icon' => ['nullable', 'string', 'max:50'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama program studi wajib diisi.',
            'slug.unique' => 'Slug sudah digunakan, gunakan slug lain.',
            'slug.alpha_dash' => 'Slug hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'department.required' => 'Jurusan wajib diisi.',
            'level.in' => 'Jenjang harus D3 atau D4.',
            'degree.required' => 'Gelar wajib diisi.',
            'duration.required' => 'Durasi wajib diisi.',
            'accreditation.required' => 'Akreditasi wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
        ];
    }
}
