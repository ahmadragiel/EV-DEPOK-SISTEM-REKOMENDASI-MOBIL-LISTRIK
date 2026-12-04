<?php

namespace App\Http\Requests;

use App\Models\Mobil;
use Illuminate\Foundation\Http\FormRequest;

class RekomendasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('batas_anggaran_juta') && ! $this->filled('batas_anggaran')) {
            $this->merge([
                'batas_anggaran' => round((float) $this->input('batas_anggaran_juta') * 1_000_000, 2),
            ]);
        }

        $this->merge([
            'wilayah' => $this->filled('wilayah') ? trim((string) $this->input('wilayah')) : 'Kota Depok',
            'preferensi_baterai' => $this->filled('preferensi_baterai') ? trim((string) $this->input('preferensi_baterai')) : null,
            'standar_jarak' => $this->filled('standar_jarak') ? trim((string) $this->input('standar_jarak')) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'batas_anggaran' => ['required', 'numeric', 'min:1', 'max:100000000000'],
            'jarak_minimum' => ['required', 'integer', 'min:0', 'max:2000'],
            'preferensi_baterai' => ['nullable', 'string', 'max:50'],
            'standar_jarak' => ['nullable', 'in:CLTC,WLTP,NEDC'],
            'wilayah' => ['required', 'string', 'max:100'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if (! $this->filled('preferensi_baterai')) {
                return;
            }

            $available = Mobil::query()
                ->tampilPublik()
                ->whereNotNull('tipe_baterai')
                ->pluck('tipe_baterai')
                ->map(fn (string $type) => mb_strtolower($type))
                ->unique();

            if (! $available->contains(mb_strtolower((string) $this->input('preferensi_baterai')))) {
                $validator->errors()->add(
                    'preferensi_baterai',
                    'Preferensi baterai belum tersedia pada data kendaraan publik. Pilih opsi yang tersedia atau kosongkan.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'batas_anggaran.required' => 'Batas anggaran wajib diisi.',
            'batas_anggaran.numeric' => 'Batas anggaran harus berupa angka.',
            'batas_anggaran.min' => 'Batas anggaran minimal Rp 1.',
            'jarak_minimum.required' => 'Jarak tempuh minimum wajib diisi.',
            'jarak_minimum.integer' => 'Jarak tempuh minimum harus berupa bilangan bulat.',
            'jarak_minimum.max' => 'Jarak tempuh minimum maksimal 2.000 km.',
            'standar_jarak.in' => 'Standar jarak tempuh tidak dikenali.',
            'wilayah.required' => 'Wilayah penggunaan wajib diisi.',
        ];
    }

    public function attributes(): array
    {
        return [
            'batas_anggaran' => 'batas anggaran',
            'jarak_minimum' => 'jarak tempuh minimum',
            'preferensi_baterai' => 'preferensi baterai',
            'standar_jarak' => 'standar jarak tempuh',
            'wilayah' => 'wilayah penggunaan',
        ];
    }
}
