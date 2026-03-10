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
            'senha' => 'password', // Definido pelo factory nativamente
            'perfil' => PerfilUsuarioEnum::ADMIN,
        ]);

        // Médico
        Usuario::factory()->create([
            'nome' => 'Dr. Paulo Assis',
            'email' => 'medico@labflow.com',
            'senha' => 'password',
            'perfil' => PerfilUsuarioEnum::MEDICO,
        ]);

        // Recepcionista
        Usuario::factory()->create([
            'nome' => 'Ana Clara Recepção',
            'email' => 'recepcao@labflow.com',
            'senha' => 'password',
            'perfil' => PerfilUsuarioEnum::RECEPCIONISTA,
        ]);

        // Técnico
        Usuario::factory()->create([
            'nome' => 'Carlos Técnico',
            'email' => 'tecnico@labflow.com',
            'senha' => 'password',
            'perfil' => PerfilUsuarioEnum::TECNICO,
        ]);

        // Outros usuários gerados randomicamente
        Usuario::factory(25)->create();

        // Pacientes, Exames, Requests em grande volume para teste
        Paciente::factory(150)->create();
        Exame::factory(27)->create(); // Existem 27 nomes hardcoded na Factory

        // Exam Requests (com Históricos)
        RequisicaoExame::factory(300)->create()->each(function (RequisicaoExame $request) {
            $request->historicosStatus()->create([
                'status_novo' => $request->status,
                'alterado_por' => Usuario::inRandomOrder()->first()->id,
            ]);
        });
    }
}
