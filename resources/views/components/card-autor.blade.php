<div class="col-6 col-sm-3 col-md-2 mb-4">
    <div class="card bg-transparent border-0 h-100 text-center">
        <!-- Imagem do autor -->
        <img src="{{ asset('storage/' . $imagem) }}" class="card-img-top rounded-circle" alt="Foto de {{ $autor }}"
            style="aspect-ratio: 1 / 1; object-fit: cover; width: 100%; height: auto; min-height: 120px; background: #f0f0f0;">

        <div class="card-body d-flex flex-column">
            <!-- Autor -->
            <h5 class="card-title text-dark">{{ $autor }}</h5>
        </div>
    </div>
</div>
