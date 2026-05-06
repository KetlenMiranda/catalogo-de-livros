<nav class="navbar navbar-expand-lg" style="background-color: #f9eaf6;">
    <div class="container">
        <!-- Marca -->
        <a class="navbar-brand fw-bold" href="{{ route('site.index') }}">Catálogo de Livros</a>

        <!-- Botão hambúrguer (mobile) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
            aria-controls="mainNav" aria-expanded="false" aria-label="Alternar navegação">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Links de navegação -->
        <div class="collapse navbar-collapse justify-content-center" id="mainNav">
            <ul class="navbar-nav">
                <li class="nav-item mx-1">
                    <a class="btn btn-outline-dark" href="{{ route('livros.show') }}"><i
                            class="bi bi-book-half me-2"></i>Livros</a>
                </li>
                <li class="nav-item mx-1">
                    <a class="btn btn-outline-dark" href="{{ route('autores.show') }}"><i
                            class="bi bi-person me-2"></i>Autores</a>
                </li>
                <li class="nav-item mx-1">
                    <a class="btn btn-outline-dark" href="{{ route('sobre-nos.index') }}"><i
                            class="bi bi-info-circle me-2"></i>Sobre Nós</a>
                </li>
                <li class="nav-item mx-1">
                    <a class="btn btn-outline-dark" href="{{ route('contato.index') }}"><i
                            class="bi bi-envelope me-2"></i>Contato</a>
                </li>
            </ul>
        </div>

        <!-- Botão Administrador -->
        <div class="d-flex">
            <a class="btn btn-success" href="{{ route('admin.site.index') }}"><i
                    class="bi bi-person-circle me-2"></i>Administrador</a>
        </div>
    </div>
</nav>
