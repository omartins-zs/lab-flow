<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\Exames\Models\Exame;
use App\Domain\Exames\Models\RequisicaoExame;
use App\Domain\Pacientes\Models\Paciente;
use App\Domain\Usuarios\Enums\PerfilUsuarioEnum;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Administrador
        Usuario::factory()->create([
            'nome' => 'Admin LabFlow',
            'email' => 'admin@labflow.com',
            'perfil' => PerfilUsuarioEnum::ADMIN,
        ]);

        // Outros usuários
        Usuario::factory(10)->create();

        // Pacientes, Exames, Requests
        Paciente::factory(50)->create();
        Exame::factory(20)->create();

        // Exam Requests (com Históricos)
        RequisicaoExame::factory(100)->create()->each(function (RequisicaoExame $request) {
            $request->historicosStatus()->create([
                'status_novo' => $request->status,
                'alterado_por' => Usuario::inRandomOrder()->first()->id,
            ]);
        });
    }
}
