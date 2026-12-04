<?php

namespace App\Http\Requests;

use App\Models\Kriteria;
use App\Models\Mobil;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PenilaianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'url_sumber' => $this->filled('url_sumber') ? trim((string) $this->input('url_sumber')) : null,
            'tanggal_verifikasi' => $this->filled('tanggal_verifikasi') ? $this->input('tanggal_verifikasi') : null,
            'catatan' => $this->filled('catatan') ? trim((string) $this->input('catatan')) : null,
        ]);
    }

    public function rules(): array
    {
        $penilaian = $this->route('penilaian');

        return [
            'mobil_id' => ['required', 'exists:mobils,id'],
            'kriteria_id' => [
                'required',
                'exists:kriterias,id',
                Rule::unique('penilaians', 'kriteria_id')
                    ->where(fn ($query) => $query->where('mobil_id', $this->input('mobil_id')))
                    ->ignore($penilaian?->id),
            ],
            'nilai' => [
                'required',
                'numeric',
                'min:0',
                'max:1000000000000000',
            ],
            'sumber_data' => ['required', 'string', 'max:255'],
            'url_sumber' => ['nullable', 'url', 'max:2048'],
            'tanggal_verifikasi' => ['nullable', 'date', 'before_or_equal:today'],
            'catatan' => ['nullable', 'string', 'max:2000'],
            'status_verifikasi' => ['required', 'in:belum_verifikasi,terverifikasi'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $kriteria = Kriteria::query()->find($this->input('kriteria_id'));

            if ($this->input('status_verifikasi') === 'terverifikasi' && ! $this->filled('tanggal_verifikasi')) {
                $validator->errors()->add('tanggal_verifikasi', 'Tanggal verifikasi wajib diisi untuk penilaian terverifikasi.');
            }

            if ($kriteria?->jenis === 'cost' && is_numeric($this->input('nilai')) && (float) $this->input('nilai') <= 0) {
                $validator->errors()->add('nilai', 'Nilai kriteria cost harus lebih dari 0.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'kriteria_id.unique' => 'Pasangan mobil dan kriteria ini sudah memiliki penilaian. Edit penilaian yang ada.',
            'nilai.min' => 'Nilai tidak boleh negatif.',
            'sumber_data.required' => 'Sumber data wajib diisi agar nilai dapat ditelusuri.',
        ];
    }
}
