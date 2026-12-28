@extends('Layouts.master')

@section('content')
<div class="w-full flex justify-center">
    <div class="flex flex-col rounded-box bg-base-100 border border-base-content/10 overflow-hidden w-full mx-2 sm:mx-0 sm:w-150 lg:w-230">
        <div class="flex items-center gap-4 w-full px-5 sm:px-10 py-5 border-b border-base-content/10">
            <div class="avatar avatar-placeholder">
                <div class="bg-primary text-primary-content w-14 rounded-full">
                    <span class="text-xl font-medium">{{ $user->initial() }}</span>
                </div>
            </div>

            <h2 class="text-lg font-semibold tracking-tight min-w-0 wrap-break-word">{{ $user->name }}</h2>

            <span class="badge {{ $user->position->color() }} font-medium ml-auto shrink-0">
                {{ $user->position->label() }}
            </span>
        </div>

        <dl class="grid md:grid-cols-2 gap-5 w-full px-5 sm:px-10 py-5">
            <div>
                <dt class="text-sm text-ink-muted">Código</dt>
                <dd class="font-medium tabular-nums">{{ $user->id }}</dd>
            </div>

            <div class="min-w-0">
                <dt class="text-sm text-ink-muted">E-mail</dt>
                <dd class="font-medium wrap-break-word">{{ $user->email }}</dd>
            </div>

            <div>
                <dt class="text-sm text-ink-muted">Criado em</dt>
                <dd class="font-medium tabular-nums">{{ $user->created_at->format('d/m/Y H:i') }}</dd>
            </div>

            <div>
                <dt class="text-sm text-ink-muted">Atualizado em</dt>
                <dd class="font-medium tabular-nums">{{ $user->updated_at->format('d/m/Y H:i') }}</dd>
            </div>
        </dl>

        <div class="flex flex-wrap justify-end gap-2 w-full border-t border-base-content/10 bg-base-200 px-5 py-3">
            <a href="{{ route('user.list') }}" class="btn btn-ghost mr-auto">Voltar</a>

            @can('delete', $user)
                <button type="button" onclick="my_modal_{{ $user->id }}.showModal()" class="btn btn-outline btn-error">
                    <x-heroicon-o-trash class="size-4" />Excluir
                </button>
            @endcan

            <a href="{{ route('user.edit', $user) }}" class="btn btn-primary">
                <x-heroicon-o-pencil-square class="size-4" />Editar
            </a>
        </div>
    </div>
</div>

@can('delete', $user)
    <x-modal
        id="my_modal_{{ $user->id }}"
        title="Excluir usuário"
        description="Tem certeza que deseja excluir o usuário?"
        href="{{ route('user.delete', $user) }}"
        confirm_button="Deletar"
        :delete="true"
    ></x-modal>
@endcan

@endsection
