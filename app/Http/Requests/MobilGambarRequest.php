<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MobilGambarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'sumber' => $this->filled('sumber') ? trim((string) $this->input('sumber')) : null,
            'url_sumber' => $this->filled('url_sumber') ? trim((string) $this->input('url_sumber')) : null,
            'lisensi' => $this->filled('lisensi') ? trim((string) $this->input('lisensi')) : null,
            'is_utama' => $this->boolean('is_utama'),
        ]);
    }

    public function rules(): array
    {
        return [
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'alt_text' => ['required', 'string', 'max:255'],
            'urutan' => ['nullable', 'integer', 'min:1', 'max:99'],
            'sumber' => ['required', 'string', 'max:255'],
            'url_sumber' => ['nullable', 'url', 'max:2048'],
            'lisensi' => ['required', 'string', 'max:255'],
            'is_utama' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'gambar.image' => 'Berkas galeri harus berupa gambar.',
            'gambar.mimes' => 'Gambar harus berformat JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 4 MB.',
            'alt_text.required' => 'Teks alternatif wajib diisi untuk aksesibilitas.',
            'sumber.required' => 'Sumber atau pemilik gambar wajib dicatat.',
            'lisensi.required' => 'Informasi lisensi atau hak penggunaan gambar wajib dicatat.',
        ];
    }
}
