<?php

namespace App\Http\Controllers;

use App\Actions\Fortify\PasswordValidationRules;
use App\Enums\UserPositions;
use App\Helpers\LogHelper;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    use PasswordValidationRules;

    private User $currentUser;

    private array $positions;

    public function __construct()
    {
        $this->currentUser = auth()->user();
        $this->positions = UserPositions::cases();
    }

    public function list(Request $request)
    {
        $breadcrumbs = [
            ['href' => route('home'), 'name' => 'Home'],
            ['href' => '', 'name' => 'Gerenciar usuários'],
        ];

        $namePage = 'Listagem de usuários';

        $query = User::query();

        if ($request->filled('codigo')) {
            $query->where('id', $request->input('codigo'));
        }

        if ($request->filled('nome')) {
            $query->whereLike('name', '%'.$request->input('nome').'%');
        }

        if ($request->filled('email')) {
            $query->whereLike('email', '%'.$request->input('email').'%');
        }

        if ($request->filled('cargo')) {
            $query->where('position', $request->input('cargo'));
        }

        if ($request->filled('data_inicial')) {
            $query->whereDate('created_at', '>=', $request->input('data_inicial'));
        }

        if ($request->filled('data_final')) {
            $query->whereDate('created_at', '<=', $request->input('data_final'));
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view(
            'user.list',
            [
                'users' => $users,
                'breadcrumbs' => $breadcrumbs,
                'positions' => $this->positions,
                'namePage' => $namePage,
            ]
        );
    }

    public function new()
    {
        $breadcrumbs = [
            ['href' => route('home'), 'name' => 'Home'],
            ['href' => route('user.list'), 'name' => 'Gerenciar usuários'],
            ['href' => '', 'name' => 'Novo usuário'],
        ];

        $namePage = 'Novo usuário';

        return view(
            'user.edit',
            [
                'breadcrumbs' => $breadcrumbs,
                'positions' => $this->positions,
                'namePage' => $namePage,
            ]
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)],
            'position' => ['required', Rule::enum(UserPositions::class)],
            'password' => $this->passwordRules(),
        ]);

        try {
            DB::beginTransaction();

            $user = User::create($data);

            DB::commit();

            Log::info("Usuario: $user->id | criado pelo usuario: {$this->currentUser->id}");
        } catch (Exception $e) {
            DB::rollBack();

            LogHelper::logError($e);

            return redirect()->route('user.new')
                ->with('error', 'Não foi possível criar o usuário, entre em contato com nosso suporte técnico!');
        }

        return redirect()->route('user.list')->with('success', 'Usuário cadastrado com sucesso!');
    }

    public function view(User $user)
    {
        $breadcrumbs = [
            ['href' => route('home'), 'name' => 'Home'],
            ['href' => route('user.list'), 'name' => 'Gerenciar usuários'],
            ['href' => '', 'name' => 'Visualizar usuário'],
        ];

        $namePage = 'Visualizar usuário';

        return view(
            'user.view',
            [
                'user' => $user,
                'breadcrumbs' => $breadcrumbs,
                'namePage' => $namePage,
            ]
        );
    }

    public function edit(User $user)
    {
        $breadcrumbs = [
            ['href' => route('home'), 'name' => 'Home'],
            ['href' => route('user.list'), 'name' => 'Gerenciar usuários'],
            ['href' => '', 'name' => 'Editar usuário'],
        ];

        $namePage = 'Editar usuário';

        return view(
            'user.edit',
            [
                'user' => $user,
                'breadcrumbs' => $breadcrumbs,
                'positions' => $this->positions,
                'namePage' => $namePage,
            ]
        );
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
            'position' => ['required', Rule::enum(UserPositions::class)],
            // Senha em branco mantém a atual
            'password' => $request->anyFilled(['password', 'password_confirmation'])
                ? $this->passwordRules()
                : ['exclude'],
        ]);

        // Evita que o admin perca o próprio acesso
        if ($user->id == $this->currentUser->id && $data['position'] != $user->position->value) {
            return redirect()->route('user.edit', $user)
                ->with('error', 'Não é possível alterar o seu próprio cargo!');
        }

        try {
            DB::beginTransaction();

            $user->update($data);

            DB::commit();

            Log::info("Usuario: $user->id | atualizado por: {$this->currentUser->id}");
        } catch (Exception $e) {
            DB::rollBack();

            LogHelper::logError($e);

            return redirect()->route('user.list')
                ->with('error', 'Não foi possível atualizar o usuário, entre em contato com nosso suporte técnico!');
        }

        return redirect()->route('user.list')->with('success', 'Usuário atualizado com sucesso!');
    }

    public function delete(User $user)
    {
        try {
            DB::beginTransaction();

            $id = $user->id;

            $user->delete();

            DB::commit();

            Log::info("Usuario: $id | deletado por: {$this->currentUser->id}");
        } catch (Exception $e) {
            DB::rollBack();

            LogHelper::logError($e);

            if ($e->getCode() == 23000) {
                return redirect()->route('user.list')
                    ->with('error', 'Não foi possível excluir o usuário, existem chamados ou mensagens atrelados a ele!');
            }

            return redirect()->route('user.list')
                ->with('error', 'Não foi possível excluir o usuário, entre em contato com nosso suporte técnico!');
        }

        return redirect()->route('user.list')->with('success', 'Usuário excluído com sucesso!');
    }
}
