<?php

declare(strict_types=1);

namespace App\Domain\Exames\Listeners;

use App\Domain\Exames\Enums\StatusExameEnum;
use App\Domain\Exames\Events\StatusExameAlterado;
use App\Domain\Exames\Notifications\NotificacaoExameConcluido;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class NotificarMedicoConclusaoExame implements ShouldQueue
{
    use InteractsWithQueue;

    public string $connection = 'redis';

    public string $queue = 'default';

    public function handle(StatusExameAlterado $event): void
    {
        // Verifica se o novo status é 'CONCLUIDO'
        if ($event->statusNovo !== StatusExameEnum::CONCLUIDO) {
            return;
        }

        $requisicao = $event->requisicao;
        $medico = $requisicao->solicitante;

        if ($medico) {
            // Emite notificação para o Médico
            $medico->notify(new NotificacaoExameConcluido($requisicao));
            Log::info("Médico {$medico->nome} (ID: {$medico->id}) notificado sobre conclusão do exame Requisição ID: {$requisicao->id} via Fila.");
        }
    }
}
