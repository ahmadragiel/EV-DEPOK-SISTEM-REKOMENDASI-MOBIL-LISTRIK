<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubkriteriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $subkriteria = $this->route('subkriteria');

        return [
            'kriteria_id' => ['required', 'exists:kriterias,id'],
            'skor' => [
                'required',
                'integer',
                'between:1,5',
                Rule::unique('subkriterias', 'skor')
                    ->where(fn ($query) => $query->where('kriteria_id', $this->input('kriteria_id')))
                    ->ignore($subkriteria?->id),
            ],
            'deskripsi' => ['required', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'skor.between' => 'Skor subkriteria harus berada pada rentang 1 sampai 5.',
            'skor.unique' => 'Skor tersebut sudah dipakai untuk kriteria ini.',
        ];
    }
}
