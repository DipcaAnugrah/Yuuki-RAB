<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BoqItemRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'division_id'  => ['required', 'exists:boq_divisions,id'],
            'kode_item'    => ['nullable', 'string', 'max:20'],
            'nama_item'    => ['required', 'string', 'max:255'],
            'volume'       => ['required', 'numeric', 'min:0'],
            'satuan'       => ['required', 'string', 'max:20'],
            'harga_satuan' => ['required', 'numeric', 'min:0'],
            'realisasi'    => ['nullable', 'numeric', 'min:0'],
            'keterangan'   => ['nullable', 'string', 'max:1000'],
            'urutan'       => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'division_id.required'  => 'Divisi wajib dipilih.',
            'division_id.exists'    => 'Divisi tidak ditemukan.',
            'nama_item.required'    => 'Nama item wajib diisi.',
            'volume.required'       => 'Volume wajib diisi.',
            'volume.numeric'        => 'Volume harus berupa angka.',
            'harga_satuan.required' => 'Harga satuan wajib diisi.',
            'harga_satuan.numeric'  => 'Harga satuan harus berupa angka.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Bersihkan format angka dari input user
        foreach (['harga_satuan', 'realisasi'] as $field) {
            if ($this->has($field)) {
                $clean = str_replace(['.', ','], ['', '.'], $this->$field);
                // Jika ada dua titik setelah replace, ambil yang terakhir sebagai desimal
                $this->merge([$field => is_numeric($clean) ? $clean : 0]);
            }
        }
    }
}
