<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Domain\Pacientes\Models\Paciente;
use Illuminate\Database\Eloquent\Factories\Factory;

class PacienteFactory extends Factory
{
    protected $model = Paciente::class;

    public function definition(): array
    {
        return [
            'nome' => fake()->name(),
            'data_nascimento' => fake()->dateTimeBetween('-80 years', '-18 years')->format('Y-m-d'),
            'documento' => fake()->unique()->numerify('###.###.###-##'),
            'telefone' => fake()->phoneNumber(),
            'email' => fake()->unique()->safeEmail(),
        ];
    }
}
