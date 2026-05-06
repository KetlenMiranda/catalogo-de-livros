<section class="py-5">
    <div class="container">
        <h2 class="display-5 m-5 text-center">Autores Cadastrados</h2>

        <!-- Botão “Adicionar” aciona o modal de criação -->
        <button class="btn btn-lg text-success ms-2" data-bs-toggle="modal" data-bs-target="#createAutorModal">
            <i class="bi bi-plus-square-fill me-2"></i>Adicionar
        </button>

        <div class="row mt-4">
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Nome</th>
                                <th>Imagem</th>
                                <th>Url (imagem)</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($autores as $autor)
                                <tr>
                                    <td>{{ $autor->id }}</td>
                                    <td>{{ $autor->nome }}</td>
                                    <td>
                                        <img src="{{ asset('storage/' . $autor->imagem) }}" alt="Foto do autor"
                                            class="img-thumbnail" style="width:100px">
                                    </td>
                                    <td>{{ $autor->imagem }}</td>
                                    <td>
                                        <!-- Editar -->
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#editAutorModal{{ $autor->id }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <!-- Excluir -->
                                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteAutorModal{{ $autor->id }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        Nenhum autor cadastrado.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Modal de criação --}}
<x-crud-modal id="createAutorModal" action="{{ route('admin.autores.store') }}" method="POST" title="Adicionar Autor"
    submit-text="Salvar" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label">Nome</label>
        <input name="nome" type="text" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Imagem do Autor</label>
        <input name="imagem" type="file" class="form-control" accept="image/*" required>
    </div>
</x-crud-modal>

@foreach ($autores as $autor)
    {{-- Modal de edição --}}
    <x-crud-modal id="editAutorModal{{ $autor->id }}" action="{{ route('admin.autores.update', $autor) }}"
        method="PUT" title="Editar Autor" submit-text="Atualizar" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Nome</label>
            <input name="nome" type="text" class="form-control" value="{{ $autor->nome }}" required>
        </div>
        <div class="mb-3">
            <label for="imagemEdit{{ $autor->id }}" class="form-label">Imagem do Autor</label>
            <input name="imagem" id="imagemEdit{{ $autor->id }}" type="file" class="form-control"
                accept="image/*">
            <small class="text-muted">Deixe em branco para manter a imagem atual.</small>
        </div>
    </x-crud-modal>

    {{-- Modal de exclusão --}}
    <x-crud-modal id="deleteAutorModal{{ $autor->id }}" action="{{ route('admin.autores.destroy', $autor) }}"
        method="DELETE" title="Excluir Autor" submit-text="Excluir">
        <p>
            Tem certeza que deseja excluir o autor
            <strong>"{{ $autor->nome }}"</strong>?
        </p>
    </x-crud-modal>
@endforeach
