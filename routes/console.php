<?php

declare(strict_types=1);

use App\Domain\Exames\Console\VerificarExamesEmAtrasoCommand;
use Illuminate\Support\Facades\Schedule;

// Roda a cada uma hora para verificar atrasos na nossa Base da Clínica
Schedule::command(VerificarExamesEmAtrasoCommand::class)->hourly();

// Limpar records expirados de filas...
Schedule::command('queue:prune-batches')->daily();
