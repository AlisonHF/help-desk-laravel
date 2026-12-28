@extends('Layouts.master')

@section('content')
<div class="max-w-full mx-10 px-20 py-5 rounded-box border border-base-content/10">
    <form class="grid grid-cols-4 md:grid-cols-4 gap-3" method="GET" action="{{ route('user.list') }}">
        @csrf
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
                <legend>Nome</legend>
                <label class="input input-bordered w-full">
                    <input id="nome" name="nome" value="{{ request('nome') ?? '' }}"/>
                </label>
            </fieldset>
        </div>
        <div class="col-span-3 md:col-span-1">
            <fieldset class="fieldset">
                <legend>E-mail</legend>
                <label class="input input-bordered w-full">
                    <input id="email" name="email" value="{{ request('email') ?? '' }}"/>
                </label>
            </fieldset>
        </div>
        <div class="col-span-3 md:col-span-1">
            <fieldset class="fieldset">
                <legend>Cargo</legend>
                <label class="select select-bordered w-full">
                    <select name="cargo">
                        <option value="">Selecione</option>
                        @foreach($positions as $position)
                            <option 
                                value="{{ $position->value }}"
                                @selected(request('cargo') == $position->value)
                            >
                                {{ $position->label() }}
                            </option>
                        @endforeach
                    </select>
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
        <div class="col-span-2">
            &nbsp
        </div>
        <div class="col-span-1">
            <fieldset class="fieldset">
                <legend>&nbsp</legend>
                <button class="btn btn-outline btn-primary" type="submit">Pesquisar</button>
            </fieldset>
        </div>
    </form>
</div>

<div class="flex w-full flex-col">
    <div class="divider mx-10"></div>
</div>

@if(!$users->isEmpty())
    <div class="w-full">
        <div class="w-full flex justify-end">
            <a href="{{ route('user.new') }}" type="button" class="btn btn-primary btn-outline mx-10 mb-2">
                <x-heroicon-s-user class="size-4"/>Novo usuário
            </a>
        </div>

        <div class="overflow-x-auto rounded-box border border-base-content/10 bg-base-100 hidden md:block mx-10">
            <table class="table">
                <thead class="text-ink-muted">
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Cargo</th>
                        <th>Criado em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr class="hover:bg-base-200 transition-colors">
                            <td class="tabular-nums font-medium text-ink-muted">{{ $user->id }}</td>
                            <td class="sm:w-80 font-medium">{{ $user->name }}</td>
                            <td class="sm:w-40 text-ink-muted">{{ $user->email }}</td>
                            <td class="sm:w-50 min-w-40">
                                <span class="badge {{ $user->position->color() }}">
                                    {{  $user->position->label()  }}
                                </span>
                            </td>
                            <td class="text-ink-muted tabular-nums">{{ $user->created_at->format('d/m/Y H:i') }}</td>                            
                            <td class="flex flex-row gap-1 h-20 items-center">
                                <a href="{{ route('user.view', $user->id) }}" title="Visualizar"
                                    class="text-ink-faint hover:text-primary transition-colors">
                                    <x-heroicon-o-eye class="size-5" />
                                </a>

                                <a href="{{ route('user.edit', $user->id) }}" title="Editar"
                                    class="text-ink-faint hover:text-primary transition-colors">
                                    <x-heroicon-o-pencil-square class="size-5" />
                                </a>

                                @can('delete', $user)
                                    <button class="hover:cursor-pointer text-ink-faint hover:text-error transition-colors" type="button" onclick="my_modal_{{ $user->id }}.showModal()" title="Excluir">
                                        <x-heroicon-o-trash class="size-5"/>
                                    </button>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="md:hidden grid grid-rows-1 gap-4 mx-2">
        @foreach($users as $user)
            <div class="card w-full min-w-0 bg-base-100 card-xs border border-base-content/10">
                <div class="card-body">
                    <div class="justify-between flex">
                        <span class="badge {{ $user->position->color() }} text-[10px] p-2 font-medium">
                            {{ $user->position->label() }}
                        </span>
                        <span class="ml-auto text-ink-muted tabular-nums">{{ $user->created_at->format('d/m/Y H:i') }}</span>
                    </div>

                    <h2 class="card-title">{{ $user->name }}</h2>

                    <p class="truncate text-ink-muted">{{ $user->email }}</p>

                    <div class="flex items-center justify-between gap-2 border-t border-base-content/10 pt-2 mt-1">

                        <div class="flex gap-2 shrink-0">
                            <a href="{{ route('user.view', $user->id) }}" class="flex hover:underline text-ink-muted">
                                <x-heroicon-o-eye class="size-4" />Visualizar
                            </a>

                            <a href="{{ route('user.edit', $user->id) }}" title="Editar" class="flex hover:underline text-ink-muted">
                                <x-heroicon-o-pencil-square class="size-4" />Editar
                            </a>

                            @can('delete', $user)
                                <button class="flex hover:cursor-pointer text-error hover:underline"
                                type="button" onclick="my_modal_{{ $user->id }}.showModal()" title="Excluir">
                                    <x-heroicon-o-trash class="size-4"/>Excluir
                                </button>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <h2 class="text-ink-muted text-center">Nenhum usuário encontrado com esses filtros...</h2>
@endif

<div class="flex justify-center items-center my-5">
    {{ $users->links() }}
</div>

@foreach($users as $user)
    <x-modal
        id="my_modal_{{ $user->id }}"
        title="Excluir usuário"
        description="Tem certeza que deseja excluir o usuário?"
        href="{{ route('user.delete', $user) }}"
        confirm_button="Deletar"
        :delete="true"
    ></x-modal>
@endforeach

@endsection
