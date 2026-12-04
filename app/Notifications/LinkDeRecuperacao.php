<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LinkDeRecuperacao extends Notification
{
    public function __construct(public readonly string $token) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $caminho = route('administrador.senha.redefinir', ['token' => $this->token], absolute: false);

        return (new MailMessage)
            ->subject('Defina sua senha do Estou Aqui MultiRio')
            ->greeting('Olá, '.$notifiable->nome.'!')
            ->line('Use o link abaixo para definir a senha da sua conta no Estou Aqui MultiRio.')
            ->action('Definir senha', rtrim(config('app.url'), '/').$caminho)
            ->line('O link é de uso único e expira em 30 minutos.')
            ->line('Se você não solicitou essa alteração, ignore este e-mail.')
            ->salutation('Equipe Estou Aqui MultiRio');
    }
}
