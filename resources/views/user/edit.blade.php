@extends('Layouts.master')

@section('content')
<div class="w-full flex justify-center">
    <form
        method="POST"
        action="{{ isset($user) ? route('user.update', $user) : route('user.store') }}"
        class="flex flex-col items-center rounded-box bg-base-100 border border-base-content/10 overflow-hidden sm:w-150 lg:w-230"
    >
        @csrf

        @if (isset($user))
            @method('PATCH')
        @endif

        <div class="flex flex-col items-center w-full px-10 py-3">
            <fieldset class="fieldset w-full">
                <legend class="fieldset-legend">Nome</legend>
                <label class="input input-bordered w-full">
                    <input
                        name="name"
                        type="text"
                        value="{{ old('name', $user->name ?? '') }}"
                        maxlength="255"
                        placeholder="Roberto Freitas"
                    />
                </label>

                @error('name')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </fieldset>

            <fieldset class="fieldset w-full">
                <legend class="fieldset-legend">E-mail</legend>
                <label class="input input-bordered w-full">
                    <input
                        name="email"
                        type="email"
                        value="{{ old('email', $user->email ?? '') }}"
                        maxlength="100"
                        placeholder="roberto@gmail.com"
                    />
                </label>
                @error('email')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </fieldset>

            <fieldset class="fieldset w-full">
                <legend class="fieldset-legend">Cargo</legend>
                <label class="select select-bordered w-full">
                    <select name="position">
                        <option value="">Selecione</option>
                        @foreach($positions as $position)
                            <option
                                value="{{ $position->value }}"
                                @selected(old('position', $user->position->value ?? '') == $position->value)
                            >
                                {{ $position->label() }}
                            </option>
                        @endforeach
                    </select>
                </label>
                @error('position')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </fieldset>

            <div class="w-full md:grid md:grid-cols-2 md:gap-2">
                <fieldset class="fieldset w-full">
                    <legend class="fieldset-legend">Senha</legend>
                    <label class="input input-bordered w-full">
                        <input
                            name="password"
                            type="password"
                            maxlength="32"
                            autocomplete="new-password"
                        />
                    </label>
                    @error('password')
                        <span class="text-error text-sm">{{ $message }}</span>
                    @else
                        <small class="text-xs text-ink-muted">
                            {{ isset($user) ? 'Deixe em branco para manter a senha atual' : 'A senha deve conter no mínimo 8 caracteres' }}
                        </small>
                    @enderror
                </fieldset>

                <fieldset class="fieldset w-full">
                    <legend class="fieldset-legend">Confirme a senha</legend>
                    <label class="input input-bordered w-full">
                        <input
                            name="password_confirmation"
                            type="password"
                            maxlength="32"
                            autocomplete="new-password"
                        />
                    </label>
                    @error('password_confirmation')
                        <span class="text-error text-sm">{{ $message }}</span>
                    @enderror
                </fieldset>
            </div>
        </div>

        <div class="gap-2 w-full border-t border-base-content/10 bg-base-200 px-5 py-3">
            @if(isset($user))
                <span class="text-ink-muted text-sm mr-3">Criado em:
                    <span class="font-semibold">
                        {{ $user->created_at->format('d/m/Y H:i') }}
                    </span>
                </span>
            @endif
            <button type="submit" class="btn btn-primary float-right w-50">Enviar</button>
        </div>
    </form>
</div>

@endsection
