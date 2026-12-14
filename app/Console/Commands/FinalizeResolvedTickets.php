<?php

namespace App\Console\Commands;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

#[Signature('tickets:finalize-resolved {--days=2}')]
#[Description('Finaliza chamados resolvidos há mais de N dias')]
class FinalizeResolvedTickets extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $limit = now()->subDays((int) $this->option('days'));

        $total = Ticket::where('status', TicketStatus::Resolvido->value)
            ->where('completed_in', '<=', $limit)
            ->update(['status' => TicketStatus::Finalizado->value]);

        Log::info("Cron: {$total} chamado(s) finalizados automaticamente.");

        $this->info("{$total} chamado(s) finalizados");

        return self::SUCCESS;
    }
}
