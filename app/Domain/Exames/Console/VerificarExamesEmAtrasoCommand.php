<?php

declare(strict_types=1);

namespace App\Domain\Exames\Console;

use App\Domain\Exames\Enums\NivelUrgenciaEnum;
use App\Domain\Exames\Enums\StatusExameEnum;
use App\Domain\Exames\Jobs\NotificarAtrasoCriticoAdministradoresJob;
use App\Domain\Exames\Models\RequisicaoExame;
use App\Domain\Exames\Services\ServicoCalculadoraPrioridade;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class VerificarExamesEmAtrasoCommand extends Command
{
    protected $signature = 'exames:verificar-atrasos';

    protected $description = 'Verifica os SLAs dos exames em andamento, aumenta a prioridade e alerta administradores caso necessário.';

    public function handle(ServicoCalculadoraPrioridade $calculadora): int
    {
        $this->info('Iniciando rotina de verificação de SLAs dos exames...');

        // Pegamos todos que ainda não concluíram
        $pendentes = RequisicaoExame::query()
            ->with(['exame', 'paciente'])
            ->whereIn('status', [StatusExameEnum::SOLICITADO, StatusExameEnum::COLETADO, StatusExameEnum::EM_ANALISE])
            ->get();

        $qtdRecalculados = 0;
        $qtdAlertas = 0;

        /** @var RequisicaoExame $requisicao */
        foreach ($pendentes as $requisicao) {
            $prioridadeVelha = $requisicao->prioridade_calculada;

            // Recalcula todas as lógicas, inclusive o bônus de atraso via `EstrategiaAtraso` do Strategy Pattern
            $calculadora->calcularESalvar($requisicao);

            if ($requisicao->prioridade_calculada > $prioridadeVelha) {
                $qtdRecalculados++;
            }

            // Regra 2: Se Urgente e Parado há mais de 24h desde a requisição
            if ($requisicao->nivel_urgencia === NivelUrgenciaEnum::URGENTE) {
                $horasDesdeRequisicao = Carbon::parse($requisicao->solicitado_em)->diffInHours(now());
                if ($horasDesdeRequisicao >= 24) {
                    NotificarAtrasoCriticoAdministradoresJob::dispatch($requisicao);
                    $qtdAlertas++;
                }
            }
        }

        $this->info("Concluído. Prioridade recalculada de {$qtdRecalculados} exames e {$qtdAlertas} alertas emitidos para fila.");
        Log::info("Rotina exames:verificar-atrasos executada ({$qtdRecalculados} recalculados, {$qtdAlertas} urgências notificadas).");

        return self::SUCCESS;
    }
}
