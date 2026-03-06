<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Domain\Exames\Enums\TipoExameEnum;
use App\Domain\Exames\Models\Exame;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExameFactory extends Factory
{
    protected $model = Exame::class;

    public function definition(): array
    {
        return [
            'nome' => fake()->randomElement(['Hemograma', 'Glicemia', 'Colesterol', 'Urina', 'Tireoide']),
            'tipo' => fake()->randomElement(TipoExameEnum::cases()),
            'prioridade_base' => fake()->numberBetween(1, 10),
            'horas_maximas_processamento' => fake()->randomElement([12, 24, 48, 72]),
        ];
    }
}
