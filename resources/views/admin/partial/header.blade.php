<nav class="navbar navbar-expand-lg dark" style="background-color: #f9eaf6;">
    <div class="container">
        <!-- Marca -->
        <a class="navbar-brand fw-bold" href="{{ route('admin.site.index') }}">Catálogo de Livros<span
                class="badge text-primary-emphasis bg-primary-subtle ms-2">Área Administrativa</span></a>

        <!-- Botão hambúrguer (mobile) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
            aria-controls="mainNav" aria-expanded="false" aria-label="Alternar navegação">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Botão Logout -->
        <div class="d-flex">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger">
                    <i class="bi bi-box-arrow-right me-2"></i>Sair
                </button>
            </form>
        </div>
    </div>
</nav>
