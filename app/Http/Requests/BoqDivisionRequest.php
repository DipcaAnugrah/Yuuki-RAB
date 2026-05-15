<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BoqDivisionRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'project_id'  => ['required', 'exists:projects,id'],
            'nama_divisi' => ['required', 'string', 'max:255'],
            'urutan'      => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'project_id.required'  => 'Proyek wajib dipilih.',
            'project_id.exists'    => 'Proyek tidak ditemukan.',
            'nama_divisi.required' => 'Nama divisi wajib diisi.',
        ];
    }
}
