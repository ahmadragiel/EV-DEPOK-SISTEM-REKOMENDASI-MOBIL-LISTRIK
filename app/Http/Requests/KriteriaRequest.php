<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KriteriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'kode' => $this->filled('kode') ? strtoupper(trim((string) $this->input('kode'))) : null,
            'is_aktif' => $this->boolean('is_aktif'),
        ]);
    }

    public function rules(): array
    {
        $kriteria = $this->route('kriteria');

        return [
            'kode' => [
                'required',
                'string',
                'max:10',
                'alpha_num',
                Rule::unique('kriterias', 'kode')->ignore($kriteria?->id),
            ],
            'nama_kriteria' => ['required', 'string', 'max:100'],
            'jenis' => ['required', 'in:cost,benefit'],
            'bobot' => ['required', 'numeric', 'min:0', 'max:1'],
            'satuan' => ['nullable', 'string', 'max:30'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'is_aktif' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode.alpha_num' => 'Kode kriteria hanya boleh berisi huruf dan angka.',
            'bobot.min' => 'Bobot tidak boleh negatif.',
            'bobot.max' => 'Bobot tidak boleh lebih dari 1.',
        ];
    }
}
