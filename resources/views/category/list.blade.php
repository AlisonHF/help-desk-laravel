@extends('Layouts.master')

@section('content')
<div class="max-w-full mx-10 px-20 py-5 rounded-box border border-base-content/10">
    <form class="grid grid-cols-4 md:grid-cols-4 gap-3" method="GET" action="{{ route('category.list') }}">
        <div class="col-span-3 md:col-span-1">
            <fieldset class="fieldset w-full">
                <legend>Código</legend>
                <label class="input input-bordered w-full">
                    <input id="codigo" name="codigo" value="{{ request('codigo') ?? '' }}"/>
                </label>
            </fieldset>
        </div>
        <div class="col-span-3 md:col-span-1">
            <fieldset class="fieldset">
                <legend>Descrição</legend>
                <label class="input input-bordered w-full">
                    <input id="descricao" name="descricao" value="{{ request('descricao') ?? '' }}"/>
                </label>
            </fieldset>
        </div>
        <div class="col-span-3 md:col-span-1">
            <fieldset class="fieldset">
                <legend>Data inicial</legend>
                <label class="input input-bordered w-full">
                    <input type="date" id="data_inicial" name="data_inicial" value="{{ request('data_inicial') ?? '' }}"/>
                </label>
            </fieldset>
        </div>
        <div class="col-span-3 md:col-span-1">
            <fieldset class="fieldset">
                <legend>Data final</legend>
                <label class="input input-bordered w-full">
                    <input type="date" id="data_final" name="data_final" value="{{ request('data_final') ?? '' }}"/>
                </label>
            </fieldset>
        </div>
        <div class="col-span-3 md:col-span-1">
            <fieldset class="fieldset">
                <button class="btn btn-outline btn-primary" type="submit">Pesquisar</button>
            </fieldset>
        </div>
    </form>
</div>

<div class="flex w-full flex-col">
    <div class="divider mx-10"></div>
</div>

<div class="w-full flex justify-end">
    <a href="{{ route('category.new') }}" type="button" class="btn btn-primary btn-outline mx-10 mb-2">
        <x-heroicon-s-tag class="size-4"/>Nova categoria
    </a>
</div>

@if(!$categories->isEmpty())
    <div class="w-full">
        <div class="overflow-x-auto rounded-box border border-base-content/10 bg-base-100 hidden md:block mx-10">
            <table class="table">
                <thead class="text-ink-muted">
                    <tr>
                        <th>ID</th>
                        <th>Descrição</th>
                        <th>Criado em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr class="hover:bg-base-200 transition-colors">
                            <td class="tabular-nums font-medium text-ink-muted">{{ $category->id }}</td>
                            <td class="sm:w-150 font-medium">{{ $category->description }}</td>
                            <td class="text-ink-muted tabular-nums">{{ $category->created_at->format('d/m/Y H:i') }}</td>
                            <td class="flex flex-row gap-1 h-20 items-center">
                                <a href="{{ route('category.view', $category->id) }}" title="Visualizar"
                                    class="text-ink-faint hover:text-primary transition-colors">
                                    <x-heroicon-o-eye class="size-5" />
                                </a>

                                <a href="{{ route('category.edit', $category->id) }}" title="Editar"
                                    class="text-ink-faint hover:text-primary transition-colors">
                                    <x-heroicon-o-pencil-square class="size-5" />
                                </a>

                                <button class="hover:cursor-pointer text-ink-faint hover:text-error transition-colors" type="button" onclick="my_modal_{{ $category->id }}.showModal()" title="Excluir">
                                    <x-heroicon-o-trash class="size-5"/>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="md:hidden grid grid-rows-1 gap-4 mx-2">
        @foreach($categories as $category)
            <div class="card w-full min-w-0 bg-base-100 card-xs border border-base-content/10">
                <div class="card-body">
                    <div class="justify-between flex">
                        <span class="text-ink-muted tabular-nums">#{{ $category->id }}</span>
                        <span class="ml-auto text-ink-muted tabular-nums">{{ $category->created_at->format('d/m/Y H:i') }}</span>
                    </div>

                    <h2 class="card-title">{{ $category->description }}</h2>

                    <div class="flex items-center justify-between gap-2 border-t border-base-content/10 pt-2 mt-1">

                        <div class="flex gap-2 shrink-0">
                            <a href="{{ route('category.view', $category->id) }}" class="flex hover:underline text-ink-muted">
                                <x-heroicon-o-eye class="size-4" />Visualizar
                            </a>

                            <a href="{{ route('category.edit', $category->id) }}" title="Editar" class="flex hover:underline text-ink-muted">
                                <x-heroicon-o-pencil-square class="size-4" />Editar
                            </a>

                            <button class="flex hover:cursor-pointer text-error hover:underline"
                            type="button" onclick="my_modal_{{ $category->id }}.showModal()" title="Excluir">
                                <x-heroicon-o-trash class="size-4"/>Excluir
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <h2 class="text-ink-muted text-center">Nenhuma categoria encontrada com esses filtros...</h2>
@endif

<div class="flex justify-center items-center my-5">
    {{ $categories->links() }}
</div>

@foreach($categories as $category)
    <x-modal
        id="my_modal_{{ $category->id }}"
        title="Excluir categoria"
        description="Tem certeza que deseja excluir a categoria?"
        href="{{ route('category.delete', $category) }}"
        confirm_button="Deletar"
        :delete="true"
    ></x-modal>
@endforeach

@endsection
