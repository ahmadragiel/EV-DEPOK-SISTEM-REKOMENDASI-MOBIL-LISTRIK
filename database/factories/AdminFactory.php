<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class AdminFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'username' => 'admin'.Str::lower(Str::random(6)),
            'password' => 'password',
        ];
    }
}
