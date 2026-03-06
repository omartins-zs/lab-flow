<?php

declare(strict_types=1);

namespace App\Domain\Exames\Notifications;

use App\Domain\Exames\Models\RequisicaoExame;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NotificacaoExameConcluido extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly RequisicaoExame $requisicao) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Exame Concluído: '.$this->requisicao->exame->nome)
            ->greeting('Olá, Dr(a). '.$notifiable->nome)
            ->line('O exame solicitado para o paciente acompanhado foi concluído.')
            ->line('Paciente: '.$this->requisicao->paciente->nome)
            ->action('Visualizar Laudo', url('/dashboard/exames/'.$this->requisicao->id))
            ->line('Acesse a plataforma LabFlow para verificar os resultados detalhados.');
    }
}
