<?php

namespace Database\Factories;

use App\Models\Garimpo;
use Illuminate\Database\Eloquent\Factories\Factory;

class GarimpoFactory extends Factory
{
    protected $model = Garimpo::class;

    public function definition(): array
    {
        return [
            'nome' => 'Garimpo ' . fake()->company(),
            'localizacao' => fake()->state() . ', Brasil',
            'descricao' => 'Área profissional focada em ' . fake()->word() . '.',
            'foto' => 'https://loremflickr.com/640/480/mining',
        ];
    }
}