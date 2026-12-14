<?php

namespace App\Notifications;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TicketAnsweredNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public array $backoff = [10, 60];

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Ticket $ticket,
        public User $actor
    ) {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Chamado #{$this->ticket->id} respondido")
            ->greeting("Olá, {$notifiable->name}!")
            ->line("{$this->actor->name} respondeu o seu chamado #{$this->ticket->id}: {$this->ticket->title}")
            ->action('Ver chamado', route('ticket.view', $this->ticket));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'ticket_id' => $this->ticket->id,
            'actor' => $this->actor->name,
            'message' => "O chamado #{$this->ticket->id} foi respondido por {$this->actor->name}",
        ];
    }
}
