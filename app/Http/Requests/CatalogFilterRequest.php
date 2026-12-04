<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CatalogFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'harga_max' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'jarak_min' => ['nullable', 'integer', 'min:0', 'max:2000'],
            'tipe_baterai' => ['nullable', 'string', 'max:50'],
            'standar_jarak' => ['nullable', 'in:CLTC,WLTP,NEDC'],
            'sort' => ['nullable', 'in:harga_asc,harga_desc,jarak_asc,jarak_desc,terbaru'],
        ];
    }

    public function attributes(): array
    {
        return [
            'q' => 'kata kunci',
            'harga_max' => 'harga maksimum',
            'jarak_min' => 'jarak tempuh minimum',
            'tipe_baterai' => 'tipe baterai',
            'standar_jarak' => 'standar jarak tempuh',
            'sort' => 'urutan',
        ];
    }
}
