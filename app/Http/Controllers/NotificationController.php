<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class NotificationController extends Controller
{
    private $currentUser;

    public function __construct()
    {
        $this->currentUser = auth()->user();
    }

    public function read(string $id)
    {
        try {
            $notification = $this->currentUser->notifications()->findOrFail($id);

            $notification->markAsRead();

            return redirect()->back();
        } catch (Exception $e) {
            Log::error($e->getCode().'|'.$e->getMessage(), [$e]);

            return redirect()
                ->back()
                ->with('error', 'Não foi possível marcar como lida sua notificação, entre em contato com o suporte técnico');
        }
    }

    public function readAll()
    {
        $this->currentUser->unreadNotifications->markAsRead();

        return redirect()->back();
    }

    public function open(string $notification)
    {
        $notification = $this->currentUser->notifications()->findOrFail($notification);

        $ticketId = $notification->data['ticket_id'];

        $ticket = Ticket::findOrFail($ticketId);

        Gate::authorize('view', $ticket);

        $notification->markAsRead();

        return to_route('ticket.view', $ticket);
    }

    public function list(Request $request)
    {
        $breadcrumbs = [
            ['href' => route('home'), 'name' => 'Home'],
            ['href' => route('notification.list'), 'name' => 'Notificações'],
        ];

        $namePage = 'Notificações';

        $query = $this->currentUser->notifications();

        if ($request->filled('chamado')) {
            $query->where('data->ticket_id', $request->input('chamado'));
        }

        if ($request->filled('mensagem')) {
            $query->whereLike('data->message', "%{$request->input('mensagem')}%");
        }

        if ($request->filled('enviada_em')) {
            $query->where('created_at', $request->input('enviada_em'));
        }

        if ($request->filled('status')) {
            $status = $request->status;

            switch($status) {
                case 'lidas':
                    $query->whereNotNull('read_at');
                    break;
                case 'nao_lidas':
                    $query->whereNull('read_at');
                    break;
            }
        }

        $notifications = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('notification.list', [
            'breadcrumbs' => $breadcrumbs,
            'namePage' => $namePage,
            'notifications' => $notifications,
        ]);
    }
}
