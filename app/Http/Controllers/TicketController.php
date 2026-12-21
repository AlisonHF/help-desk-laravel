<?php

namespace App\Http\Controllers;

use App\Enums\TicketStatus;
use App\Enums\TicketStatusGroup;
use App\Enums\UserPositions;
use App\Events\TicketCreated;
use App\Events\TicketResolved;
use App\Helpers\LogHelper;
use App\Models\Category;
use App\Models\Chat;
use App\Models\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class TicketController extends Controller
{
    private User $currentUser;

    public function __construct()
    {
        $this->currentUser = auth()->user();
    }

    public function new()
    {
        $categories = Category::all();

        $breadcrumbs = [
            ['href' => route('home'), 'name' => 'Home'],
            ['href' => route('ticket.list'), 'name' => 'Chamados'],
            ['href' => '', 'name' => 'Novo chamado'],
        ];

        $namePage = 'Abrir chamado';

        return view(
            'ticket.edit',
            [
                'categories' => $categories,
                'breadcrumbs' => $breadcrumbs,
                'namePage' => $namePage,
            ]
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'description' => ['required', 'string', 'min:5', 'max:2000'],
            'category_id' => ['required'],
        ]);

        try {
            DB::beginTransaction();

            $data['user_id'] = $this->currentUser->id;

            $ticket = Ticket::create($data);

            DB::commit();

            Log::info("Ticket: $ticket->id | criado pelo usuario: {$this->currentUser->id} ");
        } catch (Exception $e) {
            DB::rollBack();

            LogHelper::logError($e);

            return redirect()->route('ticket.new')
                ->with('error', 'Não foi possível criar o chamado, entre em contato com nosso suporte técnico!');
        }

        TicketCreated::dispatch($ticket, $this->currentUser);

        return redirect()->route('ticket.list')->with('success', 'Chamado cadastrado com sucesso!');

    }

    public function list(Request $request)
    {
        $breadcrumbs = [
            ['href' => route('home'), 'name' => 'Home'],
            ['href' => '', 'name' => 'Chamados'],
        ];

        $namePage = 'Listagem de chamados';

        $tickets = null;

        $userPosition = $this->currentUser->position;

        $query = Ticket::query();

        switch ($userPosition) {
            case UserPositions::Admin:
                break;
            case UserPositions::Tecnico:
                $tickets = $query->where(function ($q) {
                    $q->where('user_id', $this->currentUser->id)
                        ->orWhere('technician_id', $this->currentUser->id)
                        ->orWhere('status', TicketStatus::Aberto);
                });
                break;
            default:
                $tickets = $query->where('user_id', $this->currentUser->id);
                break;
        }

        // Filtros

        if ($request->filled('protocolo')) {
            $query->where('id', $request->input('protocolo'));
        }
        if ($request->filled('titulo')) {
            $query->whereLike('title', '%'.$request->input('titulo').'%');
        }
        if ($request->filled('categoria')) {
            $query->where('category_id', $request->input('categoria'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('situacao')) {
            $group = TicketStatusGroup::tryFrom($request->input('situacao'));

            if (! empty($group)) {
                $query->whereIn('status', $group->statuses());
            }
        }
        if ($request->filled('data_in')) {
            $query->whereDate('created_at', '>=', $request->input('data_in'));
        }
        if ($request->filled('data_fin')) {
            $query->whereDate('created_at', '<=', $request->input('data_fin'));
        }

        $tickets = $query->orderBy('created_at', 'desc')->paginate()->withQueryString();

        return view(
            'ticket.list',
            [
                'tickets' => $tickets,
                'breadcrumbs' => $breadcrumbs,
                'namePage' => $namePage,
                'categories' => Category::all(),
                'statuses' => TicketStatus::cases(),
                'groupStatus' => TicketStatusGroup::cases(),
            ]
        );
    }

    public function view(Ticket $ticket)
    {
        $breadcrumbs = [
            ['href' => route('home'), 'name' => 'Home'],
            ['href' => route('ticket.list'), 'name' => 'Chamados'],
            ['href' => '', 'name' => 'Visualizar chamado'],
        ];

        Gate::authorize('view', $ticket);

        $chats = Chat::where(['ticket_id' => $ticket->id])->orderBy('created_at', 'asc')->get();

        return view(
            'ticket.view',
            [
                'breadcrumbs' => $breadcrumbs,
                'ticket' => $ticket,
                'namePage' => 'Visualizar chamado',
                'chats' => $chats,
            ]
        );
    }

    public function edit(Ticket $ticket)
    {
        $categories = Category::all();

        $breadcrumbs = [
            ['href' => route('home'), 'name' => 'Home'],
            ['href' => route('ticket.list'), 'name' => 'Chamados'],
            ['href' => '', 'name' => 'Editar chamado'],
        ];

        $namePage = 'Editar chamado';

        return view(
            'ticket.edit',
            [
                'ticket' => $ticket,
                'breadcrumbs' => $breadcrumbs,
                'namePage' => $namePage,
                'categories' => $categories,
            ]
        );
    }

    public function update(Request $request, Ticket $ticket)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'description' => ['required', 'string', 'min:5', 'max:2000'],
            'category_id' => ['required'],
        ]);

        try {
            DB::beginTransaction();

            $ticket->update($data);

            DB::commit();

            Log::info("Ticket: $ticket->id | atualizado por: {$this->currentUser->id}");
        } catch (Exception $e) {
            DB::rollBack();

            LogHelper::logError($e);

            return redirect('ticket')
                ->with('error', 'Não foi possível atualizar o chamado, entre em contato com nosso suporte técnico!');
        }

        return redirect('ticket')->with('success', 'Chamado atualizado com sucesso!');
    }

    public function delete(Ticket $ticket)
    {
        try {
            DB::beginTransaction();

            $id = $ticket->id;

            $ticket->delete();

            DB::commit();

            Log::info("Ticket: $id | deletado por: {$this->currentUser->id}");
        } catch (Exception $e) {
            DB::rollBack();

            LogHelper::logError($e);

            if ($e->getCode() == 23000) {
                return redirect('ticket')
                    ->with('error', 'Não foi possível excluir o chamado, existem mensagens atrelado a eles!');
            }

            return redirect('ticket')
                ->with('error', 'Não foi possível excluir o chamado, entre em contato com nosso suporte técnico!');
        }

        return redirect('ticket')->with('success', 'Chamado excluído com sucesso!');
    }

    public function resolveCall(Request $request, Ticket $ticket)
    {
        $request->validate([
            'resolve_text' => ['required', 'min:10', 'max:2000']
        ]);

        try {
            DB::beginTransaction();

            if (!$ticket->technician_id) {
                if (!in_array($this->currentUser->position, UserPositions::technicianRoles())) {
                    throw new Exception("Usuário sem permissão para resolver chamados.");
                }

                $ticket->update([
                    'technician_id' => $this->currentUser->id
                ]);
            }

            if (!($ticket->technician_id == $this->currentUser->id) || !($this->currentUser->position == UserPositions::Admin)) {
                throw new Exception("O chamado está vinculado para outro técnico.");
            }

            Chat::create([
                'user_id' => $this->currentUser->id,
                'ticket_id' => $ticket->id,
                'message' => $request['resolve_text'],
            ]);

            $ticket->update([
                'status' => TicketStatus::Resolvido,
                'completed_in' => Carbon::now()
            ]);

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();

            LogHelper::logError($e);

            return redirect('ticket')
                ->with('error', 'Não foi possível resolver o chamado, entre em contato com nosso suporte técnico!');
        }

        TicketResolved::dispatch($ticket, $this->currentUser);

        return redirect('ticket')
            ->with('success', 'O chamado foi resolvido com sucesso!');
    }
}
