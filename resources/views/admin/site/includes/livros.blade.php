<section class="py-5">
    <div class="container">
        <h2 class="display-5 m-5 text-center">Livros</h2>

        <!-- Botão “Adicionar” aciona o modal de criação -->
        <button class="btn btn-lg text-success ms-2" data-bs-toggle="modal" data-bs-target="#createLivroModal">
            <i class="bi bi-plus-square-fill me-2"></i>Adicionar
        </button>

        <div class="row mt-4">
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Título</th>
                                <th>Autor</th>
                                <th>Destaque</th>
                                <th>Capa</th>
                                <th>Url (capa)</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($livros as $livro)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $livro->titulo }}</td>
                                    <td>{{ $livro->autor->nome ?? 'N/A' }}</td>
                                    <td>{{ $livro->destaque ? 'Sim' : 'Não' }}</td>
                                    <td>
                                        <img src="{{ asset('storage/' . $livro->capa) }}" alt="Capa do livro"
                                            class="img-thumbnail" style="width:100px">
                                    </td>
                                    <td>{{ $livro->capa }}</td>
                                    <td>
                                        <!-- Editar -->
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#editLivroModal{{ $livro->id }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <!-- Excluir -->
                                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteLivroModal{{ $livro->id }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">
                                        Nenhum livro cadastrado.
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
<x-crud-modal id="createLivroModal" action="{{ route('admin.livros.store') }}" method="POST" title="Adicionar Livro"
    submit-text="Salvar" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label">Título</label>
        <input name="titulo" type="text" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Autor</label>
        <select name="autor_principal" class="form-select" required>
            <option value="">Selecione um autor</option>
            @foreach ($autores as $autor)
                <option value="{{ $autor->id }}">{{ $autor->nome }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Capa do Livro</label>
        <input name="capa" type="file" class="form-control" accept="image/*" required>
    </div>
    <div class="form-check">
        <input name="destaque" type="checkbox" value="1" class="form-check-input">
        <label for="destaqueCreate" class="form-check-label">Destaque</label>
    </div>
</x-crud-modal>

@foreach ($livros as $livro)
    {{-- Modal de edição --}}
    <x-crud-modal id="editLivroModal{{ $livro->id }}" action="{{ route('admin.livros.update', $livro) }}"
        method="PUT" title="Editar Livro" submit-text="Atualizar" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Título</label>
            <input name="titulo" type="text" class="form-control" value="{{ $livro->titulo }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Autor</label>
            <select name="autor_principal" class="form-select" required>
                <option value="">Selecione um autor</option>
                @foreach ($autores as $autor)
                    <option value="{{ $autor->id }}" {{ $livro->autor_principal == $autor->id ? 'selected' : '' }}>
                        {{ $autor->nome }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Capa Atual</label><br>
            <img src="{{ asset('storage/' . $livro->capa) }}" alt="Capa atual" class="img-thumbnail"
                style="width:100px">
        </div>
        <div class="mb-3">
            <label class="form-label">Nova Capa</label>
            <input name="capa" type="file" class="form-control" accept="image/*">
            <small class="text-muted">Deixe em branco para manter a capa atual.</small>
        </div>
        <div class="form-check">
            <input name="destaque" type="checkbox" value="1" id="destaqueEdit{{ $livro->id }}"
                class="form-check-input" {{ $livro->destaque ? 'checked' : '' }}>
            <label for="destaqueEdit{{ $livro->id }}" class="form-check-label">Destaque</label>
        </div>
    </x-crud-modal>

    {{-- Modal de exclusão --}}
    <x-crud-modal id="deleteLivroModal{{ $livro->id }}" action="{{ route('admin.livros.destroy', $livro) }}"
        method="DELETE" title="Excluir Livro" submit-text="Excluir">
        <p>
            Tem certeza que deseja excluir o livro
            <strong>"{{ $livro->titulo }}"</strong>?
        </p>
    </x-crud-modal>
@endforeach
