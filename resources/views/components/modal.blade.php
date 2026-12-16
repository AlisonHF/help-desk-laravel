@props([
    'id',
    'title',
    'description',
    'href',
    'confirm_button',
    'delete' => false,
    'textarea' => '',
    'placeholder' => ''
])

<dialog id="{{ $id }}" class="modal">
    <div class="modal-box w-full">
        <h3 class="text-lg font-bold">{{ $title }}</h3>
        <p class="py-4 text-ink-muted">{{ $description }}</p>

        <form method="POST" action="{{ $href }}">
             @csrf

            @if($delete)
                @method('DELETE')
            @endif

            @if($textarea)
                <textarea name="{{ $textarea }}" class="textarea w-full" rows="5" maxlength="2000" placeholder="{{ $placeholder }}"></textarea>
                @error($textarea)
                    <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            @endif

            <div class="modal-action">
                <button class="btn {{ $delete ? 'btn-error' : 'btn-primary' }}">{{ $confirm_button }}</button>
                <button type="submit" formmethod="dialog" formnovalidate class="btn btn-ghost">Cancelar</button>
            </div>
        </form>
    </div>

    <form method="dialog" class="modal-backdrop">
        <button></button>
    </form>

</dialog>
