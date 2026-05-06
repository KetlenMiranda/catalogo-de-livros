{{-- resources/views/components/crud-modal.blade.php --}}
<div class="modal modal-lg fade" id="{{ $id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ $title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            {{-- Atenção: aqui mesclamos atributos para pegar o enctype --}}
            <form {{ $attributes->merge(['enctype' => 'multipart/form-data']) }} method="POST"
                action="{{ $action }}">
                @csrf
                @if (!in_array($method, ['GET', 'POST']))
                    @method($method)
                @endif

                <div class="modal-body">
                    {{ $slot }}
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        {{ $submitText }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
