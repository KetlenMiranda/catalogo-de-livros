<section class="py-5">
    <div class="container">
        <h2 class="display-5 m-5 text-center">Sobre Nós</h2>

        <div class="row">
            <div class="col-12">
                <div class="mb-4">
                    <p class="border rounded p-3">
                        @if (empty($sobreNos->texto))
                            <em>Nenhum conteúdo definido. Clique no botão "Editar" para adicionar informações.</em>
                        @else
                            {!! nl2br(e($sobreNos->texto)) !!}
                        @endif
                    </p>
                </div>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editSobreNosModal">
                    <i class="bi bi-pencil-square me-1"></i>Editar
                </button>
            </div>
        </div>
    </div>
</section>

{{-- Modal de edição Sobre Nós --}}
<x-crud-modal id="editSobreNosModal" action="{{ route('admin.sobre-nos.update') }}" method="PUT"
    title="Editar Sobre Nós" submit-text="Atualizar">
    <div class="mb-3">
        <label for="texto" class="form-label">Conteúdo</label>
        <textarea name="texto" id="texto" rows="6" class="form-control" required>{{ old('texto', $sobreNos->texto) }}</textarea>
    </div>
</x-crud-modal>
