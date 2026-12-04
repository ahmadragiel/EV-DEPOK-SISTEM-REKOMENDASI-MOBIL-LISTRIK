<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MobilSumberDataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'atribut' => $this->filled('atribut') ? trim((string) $this->input('atribut')) : null,
            'nilai' => $this->filled('nilai') ? trim((string) $this->input('nilai')) : null,
            'nama_sumber' => $this->filled('nama_sumber') ? trim((string) $this->input('nama_sumber')) : null,
            'url' => $this->filled('url') ? trim((string) $this->input('url')) : null,
            'catatan' => $this->filled('catatan') ? trim((string) $this->input('catatan')) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'atribut' => ['required', 'string', 'max:80'],
            'nilai' => ['required', 'string', 'max:2000'],
            'nama_sumber' => ['required', 'string', 'max:255'],
            'url' => ['required', 'url', 'max:2048'],
            'tanggal_akses' => ['required', 'date', 'before_or_equal:today'],
            'tanggal_publikasi' => ['nullable', 'date', 'before_or_equal:today'],
            'status' => ['required', 'in:terverifikasi,perlu_verifikasi'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'atribut' => 'atribut data',
            'nilai' => 'nilai data',
            'nama_sumber' => 'nama sumber',
            'url' => 'tautan sumber',
            'tanggal_akses' => 'tanggal akses',
            'tanggal_publikasi' => 'tanggal publikasi',
            'status' => 'status sumber',
        ];
    }
}
