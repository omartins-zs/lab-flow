<?php

declare(strict_types=1);

namespace App\Domain\Exames\Jobs;

use App\Domain\Exames\Models\RequisicaoExame;
use App\Domain\Usuarios\Enums\PerfilUsuarioEnum;
use App\Models\Usuario;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class NotificarAtrasoCriticoAdministradoresJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(public readonly RequisicaoExame $requisicao) {}

    public function handle(): void
    {
        // Encontra os administradores
        $admins = Usuario::where('perfil', PerfilUsuarioEnum::ADMIN)->get();

        if ($admins->isEmpty()) {
            return;
        }

        Log::warning("Enviando alerta aos Administradores sobre Requisição ID: {$this->requisicao->id} parada há +24h! (Exame Urgente)");

        // Envies um MailMessage customizado pro admin
        Notification::send($admins, new class($this->requisicao) extends \Illuminate\Notifications\Notification
        {
            public function __construct(private RequisicaoExame $req) {}

            public function via($notifiable)
            {
                return ['mail'];
            }

            public function toMail($notifiable)
            {
                return (new MailMessage)
                    ->subject('🚨 ALERTA: Exame Urgente Atrasado')
                    ->error()
                    ->greeting("Atenção Administrador {$notifiable->nome},")
                    ->line("O exame de urgência da requisição #{$this->req->id} (Paciente: {$this->req->paciente->nome}) está PARADO há mais de 24 horas.")
                    ->line("Status atual: {$this->req->status->value}")
                    ->action('Verificar Painel de Controle', url('/dashboard/exames/atrasados'));
            }
        });
    }
}
