<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Policy check di controller
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_proyek'     => ['required', 'string', 'max:255'],
            'client'          => ['required', 'string', 'max:255'],
            'lokasi'          => ['nullable', 'string', 'max:255'],
            'tipe_pekerjaan'  => ['nullable', 'string', 'max:100'],
            'project_manager' => ['nullable', 'string', 'max:100'],
            'nilai_kontrak'   => ['required', 'numeric', 'min:0'],
            'tanggal_mulai'   => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'status'          => ['nullable', Rule::in(['draft','planning','running','completed','cancelled'])],
            'progress'        => ['nullable', 'integer', 'min:0', 'max:100'],
            'retensi_pct'     => ['nullable', 'integer', 'min:0', 'max:100'],
            'keterangan'      => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_proyek.required'      => 'Nama proyek wajib diisi.',
            'client.required'           => 'Nama klien wajib diisi.',
            'nilai_kontrak.required'    => 'Nilai kontrak wajib diisi.',
            'nilai_kontrak.numeric'     => 'Nilai kontrak harus berupa angka.',
            'nilai_kontrak.min'         => 'Nilai kontrak tidak boleh negatif.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus setelah tanggal mulai.',
            'progress.min'              => 'Progress minimal 0%.',
            'progress.max'              => 'Progress maksimal 100%.',
        ];
    }

    /**
     * Sanitize & transform before validation
     */
    protected function prepareForValidation(): void
    {
        // Bersihkan format angka: "12.500.000.000" → 12500000000
        if ($this->has('nilai_kontrak')) {
            $raw = str_replace(['.', ',', 'Rp', ' '], ['', '.', '', ''], $this->nilai_kontrak);
            $this->merge(['nilai_kontrak' => $raw]);
        }

        // Set default status
        if (!$this->has('status') || blank($this->status)) {
            $this->merge(['status' => 'draft']);
        }
    }
}
