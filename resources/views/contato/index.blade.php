@extends('layout.index')

@section('titulo', 'Contato')

@section('content')
    <!-- Livros em destaque -->
    <section class="py-5">
        <div class="container">
            <h1 class="display-5 m-5 text-center">Contato</h1>
            <form action="" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="nome" class="form-label">Nome</label>
                    <input type="text" class="form-control" id="nome" name="nome" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="livro" class="form-label">Indicação de Livro</label>
                    <textarea class="form-control" id="livro" name="livro" rows="6" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Enviar</button>
                <button type="reset" class="btn btn-secondary">Limpar</button>
            </form>
        </div>
    </section>
@endsection
