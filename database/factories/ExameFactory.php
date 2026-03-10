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
        $nomesExames = [
            'Hemograma Completo', 'Glicemia em Jejum', 'Colesterol Total e Frações', 'EAS - Urina Tipo 1',
            'TSH', 'T4 Livre', 'Proteína C Reativa (PCR)', 'Creatinina', 'Ureia', 'Transaminases (TGO/TGP)',
            'Gama GT', 'Bilirrubinas', 'Ácido Úrico', 'Sódio e Potássio', 'Vitamina D (25 OH)',
            'Ressonância Magnética com Contraste', 'Ultrassom Abdominal', 'Raio-X de Tórax OIT',
            'Eletrocardiograma', 'Ecocardiograma', 'Teste de Esforço', 'Tomografia de Crânio',
            'Antígeno Prostático Específico (PSA)', 'Teste Rápido Covid-19', 'Toxoplasmose IgG / IgM',
            'Sorologia Dengue / Chikungunya', 'Cultura de Fezes (Coprocultura)',
        ];

        return [
            'nome' => fake()->randomElement($nomesExames),
            'tipo' => fake()->randomElement(TipoExameEnum::cases()),
            'prioridade_base' => fake()->numberBetween(1, 40),
            'horas_maximas_processamento' => fake()->randomElement([4, 6, 12, 24, 48, 72, 120]),
        ];
    }
}
