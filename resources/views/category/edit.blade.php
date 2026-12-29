@extends('Layouts.master')

@section('content')
<div class="w-full flex justify-center">
    <form
        method="POST"
        action="{{ isset($category) ? route('category.update', $category) : route('category.store') }}"
        class="flex flex-col items-center rounded-box bg-base-100 border border-base-content/10 overflow-hidden sm:w-150 lg:w-230"
    >
        @csrf

        @if (isset($category))
            @method('PATCH')
        @endif

        <div class="flex flex-col items-center w-full px-10 py-3">
            <fieldset class="fieldset w-full">
                <legend class="fieldset-legend">Descrição</legend>
                <label class="input input-bordered w-full">
                    <input
                        name="description"
                        type="text"
                        value="{{ old('description', $category->description ?? '') }}"
                        maxlength="255"
                        placeholder="Impressoras"
                    />
                </label>

                @error('description')
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </fieldset>
        </div>

        <div class="gap-2 w-full border-t border-base-content/10 bg-base-200 px-5 py-3">
            @if(isset($category))
                <span class="text-ink-muted text-sm mr-3">Criado em:
                    <span class="font-semibold">
                        {{ $category->created_at->format('d/m/Y H:i') }}
                    </span>
                </span>
            @endif
            <button type="submit" class="btn btn-primary float-right w-50">Enviar</button>
        </div>
    </form>
</div>

@endsection
