<?php

namespace App\Listeners;

use App\Events\TicketAnswered;
use App\Notifications\TicketAnsweredNotification;

class SendTicketAnsweredNotification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(TicketAnswered $event): void
    {
        if ($event->actor->id == $event->ticket->user_id) {
            $event->ticket->technician?->notify(new TicketAnsweredNotification($event->ticket, $event->actor));

            return;
        }

        $event->ticket->user->notify(new TicketAnsweredNotification($event->ticket, $event->actor));
    }
}
