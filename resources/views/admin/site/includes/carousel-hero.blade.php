<section class="py-5">
    <div class="container">
        <h2 class="display-5 m-5 text-center">Imagens do Carousel Hero</h2>

        <!-- Botão “Adicionar” aciona o modal de criação -->
        <button class="btn btn-lg text-success ms-2" data-bs-toggle="modal" data-bs-target="#createCarouselHeroModal">
            <i class="bi bi-plus-square-fill me-2"></i>Adicionar
        </button>

        <div class="row mt-4">
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Imagem</th>
                                <th>Url</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($carouselHeroes as $imagem)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <img src="{{ asset('storage/' . $imagem->imagem) }}" alt="Imagem do Carousel"
                                            class="img-thumbnail" style="width:100px">
                                    </td>
                                    <td>{{ $imagem->imagem }}</td>
                                    <td>
                                        <!-- Editar -->
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#editCarouselImageModal{{ $imagem->id }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <!-- Excluir -->
                                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteCarouselImageModal{{ $imagem->id }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">
                                        Nenhuma imagem cadastrada.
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
<x-crud-modal id="createCarouselHeroModal" action="{{ route('admin.carousel-hero.store') }}" method="POST"
    title="Adicionar Imagem do Carousel" submit-text="Salvar" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label">Imagem</label>
        <input name="imagem" type="file" class="form-control" accept="image/*" required>
    </div>
</x-crud-modal>

@foreach ($carouselHeroes as $imagem)
    {{-- Modal de edição --}}
    <x-crud-modal id="editCarouselImageModal{{ $imagem->id }}"
        action="{{ route('admin.carousel-hero.update', $imagem) }}" method="PUT" title="Editar Imagem do Carousel"
        submit-text="Atualizar" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Imagem Atual</label><br>
            <img src="{{ asset('storage/' . $imagem->imagem) }}" alt="Atual" class="img-thumbnail"
                style="width:100px">
        </div>
        <div class="mb-3">
            <label class="form-label">Nova Imagem</label>
            <input name="imagem" type="file" class="form-control" accept="image/*">
            <small class="text-muted">Deixe em branco para manter a imagem atual.</small>
        </div>
    </x-crud-modal>

    {{-- Modal de exclusão --}}
    <x-crud-modal id="deleteCarouselImageModal{{ $imagem->id }}"
        action="{{ route('admin.carousel-hero.destroy', $imagem) }}" method="DELETE" title="Excluir Imagem do Carousel"
        submit-text="Excluir">
        <p>
            Tem certeza que deseja excluir esta imagem?
        </p>
        <div class="mb-3">
            <img src="{{ asset('storage/' . $imagem->imagem) }}" alt="Excluir" class="img-thumbnail"
                style="width:100px">
        </div>
    </x-crud-modal>
@endforeach
