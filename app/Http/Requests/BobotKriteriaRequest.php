<?php

namespace App\Http\Requests;

use App\Models\Kriteria;
use Illuminate\Foundation\Http\FormRequest;

class BobotKriteriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'bobot' => ['required', 'array'],
        ];

        foreach (Kriteria::query()->aktif()->pluck('id') as $id) {
            $rules["bobot.{$id}"] = ['required', 'numeric', 'min:0', 'max:1'];
        }

        return $rules;
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $criteria = Kriteria::query()->aktif()->get();
            $total = 0.0;

            foreach ($criteria as $criterion) {
                $total += (float) $this->input("bobot.{$criterion->id}", 0);
            }

            if (abs($total - 1.0) > 0.0001) {
                $validator->errors()->add(
                    'bobot',
                    'Total bobot kriteria aktif harus 1,0000. Total yang Anda masukkan '.number_format($total, 4, ',', '.').'.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'bobot.required' => 'Bobot kriteria wajib diisi.',
            'bobot.*.required' => 'Setiap kriteria aktif wajib memiliki bobot.',
            'bobot.*.numeric' => 'Bobot harus berupa angka.',
            'bobot.*.min' => 'Bobot tidak boleh negatif.',
            'bobot.*.max' => 'Bobot tidak boleh lebih dari 1.',
        ];
    }
}
