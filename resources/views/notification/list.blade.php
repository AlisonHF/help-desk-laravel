@extends('Layouts.master')

@section('content')

<div class="max-w-full mx-10 px-20 py-5 rounded-box border border-base-content/10">
    <form class="grid grid-cols-4 md:grid-cols-4 gap-3" method="GET" action="{{ route('notification.list') }}">
        <div class="col-span-1">
            <fieldset class="fieldset">
                <legend>N° Chamado</legend>
                <label class="input input-bordered w-full">
                    <input name="chamado" value="{{ request('chamado') ?? '' }}">
                </label>
            </fieldset>
        </div>
        <div class="col-span-2">
            <fieldset class="fieldset">
                <legend>Mensagem</legend>
                <label class="input input-bordered w-full">
                    <input name="mensagem" value="{{ request('mensagem') ?? '' }}">
                </label>
            </fieldset>
        </div>
        <div class="col-span-1">
            <fieldset class="fieldset">
                <legend>Enviada em</legend>
                <label class="input input-bordered w-full">
                    <input name="enviada_em" type="date" value="{{ request('enviada_em') ?? '' }}">
                </label>
            </fieldset>
        </div>
        <div class="col-span-1">
            <fieldset class="fieldset">
                <legend>Status</legend>
                <label class="select select-bordered w-full">
                    <select name="status">
                        <option value="todas" @selected(request('status') == "todas")>Todas</option>
                        <option value="lidas" @selected(request('status') == "lidas")>Lidas</option>
                        <option value="nao_lidas" @selected(request('status') == "nao_lidas")>Não lidas</option>
                    </select>
                </label>
            </fieldset>
        </div>
        <div class="col-span-3">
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

@if(!empty($notifications))
<div class="w-full">
    <div class="w-full flex justify-end">
        <a href="{{ route('notification.readall') }}" type="button" class="btn btn-primary btn-outline mx-10 mb-2">
            Marcar todas como lidas
        </a>
    </div>

    <div class="overflow-x-auto rounded-box border border-base-content/10 bg-base-100 hidden md:block mx-10">
        <table class="table table-fixed">
            <thead class="text-ink-muted">
                <tr>
                    <th class="w-1/12">Chamado</th>
                    <th class="w-1/12">Usuário</th>
                    <th class="w-8/12">Mensagem</th>
                    <th class="w-2/12">Enviada em</th>
                    <th class="w-2/12">Lida em</th>
                    <th class="w-1/12">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($notifications as $notification)
                    <tr class="hover:bg-base-200 transition-colors">
                        <th class="tabular-nums font-medium text-ink-muted">{{ $notification->data['ticket_id'] }}</th>
                        <td class="text-ink-muted">{{ $notification->data['actor'] }}</td>
                        <td class="font-medium truncate" title="{{ $notification->data['message'] }}">{{ $notification->data['message'] }}</td>
                        <td class="text-ink-muted tabular-nums">{{ $notification->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-ink-muted tabular-nums">
                            {{ $notification->read_at ? $notification->read_at->format('d/m/Y H:i') : ''}}
                        </td>
                        @if(!$notification->read())
                        <td>
                            <form method="POST" action="{{ route('notification.read', $notification->id) }}">
                                @method('patch')
                                <button type="submit" class="btn btn-ghost btn-sm btn-circle" title="Marcar como lida">
                                    <x-heroicon-o-check-circle class="size-6"></x-heroicon-o-check-circle>
                                </button>
                            </form>
                        </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="flex justify-center items-center my-5">
        {{ $notifications->links() }}
    </div>
</div>
@endif

@endsection