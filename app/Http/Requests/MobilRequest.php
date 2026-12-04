<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MobilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $fitur = $this->input('fitur_utama');

        if (is_string($fitur)) {
            $fitur = collect(preg_split('/\r\n|\r|\n/', $fitur))
                ->map(fn (string $line) => trim($line))
                ->filter()
                ->values()
                ->all();
        }

        $this->merge([
            'kode_alternatif' => $this->filled('kode_alternatif') ? trim((string) $this->input('kode_alternatif')) : null,
            'tipe_baterai' => $this->filled('tipe_baterai') ? trim((string) $this->input('tipe_baterai')) : null,
            'standar_pengisian' => $this->filled('standar_pengisian') ? trim((string) $this->input('standar_pengisian')) : null,
            'standar_jarak' => $this->filled('standar_jarak') ? strtoupper(trim((string) $this->input('standar_jarak'))) : null,
            'standar_jarak_alternatif' => $this->filled('standar_jarak_alternatif') ? strtoupper(trim((string) $this->input('standar_jarak_alternatif'))) : null,
            'sumber_data' => $this->filled('sumber_data') ? trim((string) $this->input('sumber_data')) : null,
            'sumber_utama' => $this->filled('sumber_utama') ? trim((string) $this->input('sumber_utama')) : null,
            'url_sumber' => $this->filled('url_sumber') ? trim((string) $this->input('url_sumber')) : null,
            'url_sumber_utama' => $this->filled('url_sumber_utama') ? trim((string) $this->input('url_sumber_utama')) : null,
            'fitur_utama' => $fitur,
            'is_aktif' => $this->boolean('is_aktif'),
        ]);
    }

    public function rules(): array
    {
        $mobil = $this->route('mobil');

        return [
            'kode_alternatif' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^[A-Za-z0-9._-]+$/',
                Rule::unique('mobils', 'kode_alternatif')->ignore($mobil?->id),
            ],
            'merek' => ['required', 'string', 'max:80'],
            'model' => ['required', 'string', 'max:80'],
            'varian' => [
                'required',
                'string',
                'max:100',
                Rule::unique('mobils', 'varian')
                    ->where(fn ($query) => $query->where('merek', $this->input('merek'))->where('model', $this->input('model')))
                    ->ignore($mobil?->id),
            ],
            'harga' => ['required', 'numeric', 'min:1', 'max:100000000000'],
            'status_harga' => ['required', 'in:terverifikasi,perlu_verifikasi'],
            'tanggal_harga' => ['nullable', 'date', 'before_or_equal:today'],
            'kota_harga' => ['nullable', 'string', 'max:80'],
            'jarak_tempuh' => ['required', 'integer', 'min:1', 'max:2000'],
            'standar_jarak' => ['nullable', 'in:CLTC,WLTP,NEDC'],
            'jarak_tempuh_alternatif' => ['nullable', 'integer', 'min:1', 'max:2000'],
            'standar_jarak_alternatif' => ['nullable', 'in:CLTC,WLTP,NEDC'],
            'kapasitas_baterai' => ['nullable', 'numeric', 'min:0.1', 'max:1000'],
            'tipe_baterai' => ['nullable', 'string', 'max:50'],
            'daya_motor_kw' => ['nullable', 'numeric', 'min:0.1', 'max:2000'],
            'tenaga_hp' => ['nullable', 'integer', 'min:1', 'max:2000'],
            'torsi_nm' => ['nullable', 'integer', 'min:1', 'max:3000'],
            'penggerak' => ['nullable', 'string', 'max:20'],
            'garansi_baterai' => ['nullable', 'integer', 'min:0', 'max:30'],
            'garansi_baterai_km' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'batas_km_garansi' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'garansi_kendaraan_tahun' => ['nullable', 'integer', 'min:0', 'max:30'],
            'garansi_kendaraan_km' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'waktu_pengisian' => ['nullable', 'numeric', 'min:0.1', 'max:1440'],
            'dc_soc_mulai' => ['nullable', 'integer', 'min:0', 'max:99'],
            'dc_soc_akhir' => ['nullable', 'integer', 'min:1', 'max:100', 'gt:dc_soc_mulai'],
            'dc_daya_kw' => ['nullable', 'numeric', 'min:0.1', 'max:1000'],
            'waktu_pengisian_ac_jam' => ['nullable', 'numeric', 'min:0.1', 'max:100'],
            'ac_daya_kw' => ['nullable', 'numeric', 'min:0.1', 'max:1000'],
            'konektor' => ['nullable', 'string', 'max:100'],
            'catatan_pengisian' => ['nullable', 'string', 'max:1000'],
            'standar_pengisian' => ['nullable', 'string', 'max:50'],
            'panjang_mm' => ['nullable', 'integer', 'min:1000', 'max:10000'],
            'lebar_mm' => ['nullable', 'integer', 'min:1000', 'max:5000'],
            'tinggi_mm' => ['nullable', 'integer', 'min:1000', 'max:5000'],
            'jarak_sumbu_mm' => ['nullable', 'integer', 'min:1000', 'max:5000'],
            'kapasitas_bagasi_liter' => ['nullable', 'integer', 'min:0', 'max:5000'],
            'kapasitas_kursi' => ['nullable', 'integer', 'min:1', 'max:9'],
            'layanan_gratis' => ['nullable', 'string', 'max:255'],
            'bantuan_darurat' => ['nullable', 'string', 'max:255'],
            'fitur_utama' => ['nullable', 'array', 'max:30'],
            'fitur_utama.*' => ['string', 'max:160'],
            'skor_layanan' => ['nullable', 'integer', 'min:1', 'max:5'],
            'catatan_layanan' => ['nullable', 'string', 'max:2000'],
            'jumlah_dealer_depok' => ['nullable', 'integer', 'min:0', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
            'sumber_data' => ['nullable', 'string', 'max:255'],
            'url_sumber' => ['nullable', 'url', 'max:2048'],
            'sumber_utama' => ['nullable', 'string', 'max:255'],
            'url_sumber_utama' => ['nullable', 'url', 'max:2048'],
            'tanggal_akses' => ['nullable', 'date', 'before_or_equal:today'],
            'tanggal_verifikasi' => ['nullable', 'date', 'before_or_equal:today'],
            'terakhir_diperiksa' => ['nullable', 'date', 'before_or_equal:today'],
            'kedaluwarsa_data' => ['nullable', 'date', 'after_or_equal:tanggal_akses'],
            'catatan_data' => ['nullable', 'string', 'max:2000'],
            'catatan_verifikasi' => ['nullable', 'string', 'max:2000'],
            'status_verifikasi' => ['required', 'in:draft,terverifikasi'],
            'is_aktif' => ['boolean'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $verified = $this->input('status_verifikasi') === 'terverifikasi';

            if ($verified) {
                foreach ([
                    'sumber_data' => 'Sumber data',
                    'tanggal_verifikasi' => 'Tanggal verifikasi',
                    'sumber_utama' => 'Sumber utama',
                    'url_sumber_utama' => 'Tautan sumber utama',
                    'tanggal_akses' => 'Tanggal akses sumber',
                ] as $field => $label) {
                    if (! $this->filled($field)) {
                        $validator->errors()->add($field, $label.' wajib diisi saat status kendaraan terverifikasi.');
                    }
                }

                foreach ([
                    'standar_jarak' => 'Standar jarak tempuh',
                    'kapasitas_baterai' => 'Kapasitas baterai',
                    'tipe_baterai' => 'Tipe baterai',
                    'garansi_kendaraan_tahun' => 'Garansi kendaraan',
                    'skor_layanan' => 'Skor layanan purna jual',
                    'waktu_pengisian' => 'Waktu pengisian DC',
                    'dc_soc_mulai' => 'SOC awal pengisian DC',
                    'dc_soc_akhir' => 'SOC akhir pengisian DC',
                ] as $field => $label) {
                    if (! $this->filled($field)) {
                        $validator->errors()->add($field, $label.' wajib diisi untuk kendaraan terverifikasi.');
                    }
                }
            }

            if ($this->input('status_harga') === 'terverifikasi') {
                foreach (['tanggal_harga' => 'Tanggal harga', 'kota_harga' => 'Kota harga'] as $field => $label) {
                    if (! $this->filled($field)) {
                        $validator->errors()->add($field, $label.' wajib diisi saat harga terverifikasi.');
                    }
                }
            }

            if ($this->filled('jarak_tempuh_alternatif') && ! $this->filled('standar_jarak_alternatif')) {
                $validator->errors()->add('standar_jarak_alternatif', 'Standar klaim jarak alternatif wajib diisi.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'kode_alternatif.regex' => 'Kode alternatif hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung.',
            'varian.unique' => 'Kombinasi merek, model, dan varian sudah ada. Gunakan varian yang berbeda.',
            'harga.min' => 'Harga harus lebih dari nol.',
            'jarak_tempuh.min' => 'Jarak tempuh harus lebih dari nol.',
            'dc_soc_akhir.gt' => 'SOC akhir harus lebih besar dari SOC awal.',
        ];
    }

    public function attributes(): array
    {
        return [
            'kode_alternatif' => 'kode alternatif',
            'merek' => 'merek',
            'model' => 'model',
            'varian' => 'varian',
            'harga' => 'harga',
            'status_harga' => 'status harga',
            'jarak_tempuh' => 'jarak tempuh',
            'standar_jarak' => 'standar jarak tempuh',
            'kapasitas_baterai' => 'kapasitas baterai',
            'tipe_baterai' => 'tipe baterai',
            'garansi_kendaraan_tahun' => 'garansi kendaraan',
            'waktu_pengisian' => 'waktu pengisian DC',
            'dc_soc_mulai' => 'SOC awal pengisian DC',
            'dc_soc_akhir' => 'SOC akhir pengisian DC',
            'dc_daya_kw' => 'daya charger DC',
            'sumber_data' => 'sumber data',
            'sumber_utama' => 'sumber utama',
            'url_sumber_utama' => 'tautan sumber utama',
            'tanggal_akses' => 'tanggal akses',
            'tanggal_verifikasi' => 'tanggal verifikasi',
            'status_verifikasi' => 'status verifikasi',
        ];
    }
}
