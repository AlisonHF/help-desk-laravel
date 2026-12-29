<?php

namespace App\Http\Controllers;

use App\Helpers\LogHelper;
use App\Models\Category;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    private User $currentUser;

    public function __construct()
    {
        $this->currentUser = auth()->user();
    }

    public function list(Request $request)
    {
        $breadcrumbs = [
            ['href' => route('home'), 'name' => 'Home'],
            ['href' => '', 'name' => 'Gerenciar categorias'],
        ];

        $namePage = 'Listagem de categorias';

        $query = Category::query();

        if ($request->filled('codigo')) {
            $query->where('id', $request->input('codigo'));
        }

        if ($request->filled('descricao')) {
            $query->whereLike('description', '%'.$request->input('descricao').'%');
        }

        if ($request->filled('data_inicial')) {
            $query->whereDate('created_at', '>=', $request->input('data_inicial'));
        }

        if ($request->filled('data_final')) {
            $query->whereDate('created_at', '<=', $request->input('data_final'));
        }

        $categories = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view(
            'category.list',
            [
                'categories' => $categories,
                'breadcrumbs' => $breadcrumbs,
                'namePage' => $namePage,
            ]
        );
    }

    public function new()
    {
        $breadcrumbs = [
            ['href' => route('home'), 'name' => 'Home'],
            ['href' => route('category.list'), 'name' => 'Gerenciar categorias'],
            ['href' => '', 'name' => 'Nova categoria'],
        ];

        $namePage = 'Nova categoria';

        return view(
            'category.edit',
            [
                'breadcrumbs' => $breadcrumbs,
                'namePage' => $namePage,
            ]
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'description' => ['required', 'string', 'max:255', Rule::unique(Category::class)],
        ]);

        try {
            DB::beginTransaction();

            $category = Category::create($data);

            DB::commit();

            Log::info("Categoria: $category->id | criada pelo usuario: {$this->currentUser->id}");
        } catch (Exception $e) {
            DB::rollBack();

            LogHelper::logError($e);

            return redirect()->route('category.new')
                ->with('error', 'Não foi possível criar a categoria, entre em contato com nosso suporte técnico!');
        }

        return redirect()->route('category.list')->with('success', 'Categoria cadastrada com sucesso!');
    }

    public function view(Category $category)
    {
        $breadcrumbs = [
            ['href' => route('home'), 'name' => 'Home'],
            ['href' => route('category.list'), 'name' => 'Gerenciar categorias'],
            ['href' => '', 'name' => 'Visualizar categoria'],
        ];

        $namePage = 'Visualizar categoria';

        return view(
            'category.view',
            [
                'category' => $category,
                'breadcrumbs' => $breadcrumbs,
                'namePage' => $namePage,
            ]
        );
    }

    public function edit(Category $category)
    {
        $breadcrumbs = [
            ['href' => route('home'), 'name' => 'Home'],
            ['href' => route('category.list'), 'name' => 'Gerenciar categorias'],
            ['href' => '', 'name' => 'Editar categoria'],
        ];

        $namePage = 'Editar categoria';

        return view(
            'category.edit',
            [
                'category' => $category,
                'breadcrumbs' => $breadcrumbs,
                'namePage' => $namePage,
            ]
        );
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'description' => ['required', 'string', 'max:255', Rule::unique(Category::class)->ignore($category->id)],
        ]);

        try {
            DB::beginTransaction();

            $category->update($data);

            DB::commit();

            Log::info("Categoria: $category->id | atualizada por: {$this->currentUser->id}");
        } catch (Exception $e) {
            DB::rollBack();

            LogHelper::logError($e);

            return redirect()->route('category.list')
                ->with('error', 'Não foi possível atualizar a categoria, entre em contato com nosso suporte técnico!');
        }

        return redirect()->route('category.list')->with('success', 'Categoria atualizada com sucesso!');
    }

    public function delete(Category $category)
    {
        try {
            DB::beginTransaction();

            $id = $category->id;

            $category->delete();

            DB::commit();

            Log::info("Categoria: $id | deletada por: {$this->currentUser->id}");
        } catch (Exception $e) {
            DB::rollBack();

            LogHelper::logError($e);

            if ($e->getCode() == 23000) {
                return redirect()->route('category.list')
                    ->with('error', 'Não foi possível excluir a categoria, existem chamados atrelados a ela!');
            }

            return redirect()->route('category.list')
                ->with('error', 'Não foi possível excluir a categoria, entre em contato com nosso suporte técnico!');
        }

        return redirect()->route('category.list')->with('success', 'Categoria excluída com sucesso!');
    }
}
