<div class="col-12 col-sm-6 col-md-3 mb-4">
    <div class="card bg-transparent border-0 h-100 text-center">
        <!-- Imagem do livro -->
        <img src="{{ asset($imagem) }}" class="card-img-top" alt="Capa do Livro">

        <div class="card-body d-flex flex-column">
            <!-- Título -->
            <h5 class="card-title text-dark">{{ $titulo }}</h5>

            <!-- Autor -->
            <p class="card-text text-secondary mb-4">{{ $autor }}</p>
        </div>
    </div>
</div>
