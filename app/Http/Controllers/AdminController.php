<?php

namespace App\Http\Controllers;

use App\Enums\UserPositions;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function userManager(Request $request)
    {
        $breadcrumbs = [
            ['href' => route('home'), 'name' => 'Home'],
            ['href' => '', 'name' => 'Gerenciar usuários'],
        ];

        $namePage = 'Listagem de usuários';

        $positions = UserPositions::cases();

        $query = User::query();

        if ($request->filled('codigo')) {
            $query->where('id', $request->input('codigo'));
        }

        if ($request->filled('nome')) {
            $query->whereLike('name', $request->input('nome'));
        }

        if ($request->filled('email')) {
            $query->whereLike('email', $request->input('email'));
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

        $users = $query->paginate(10)->withQueryString();

        return view(
            'admin.user-manager',
            [
                'users' => $users,
                'breadcrumbs' => $breadcrumbs,
                'positions' => $positions,
                'namePage' => $namePage
            ]
        );
    }
}
