@extends('layout.index')

@section('titulo', 'Livros Cadastrados')

@section('content')
    <!-- Livros em destaque -->
    <section class="py-5">
        <div class="container">
            <h2 class="display-5 m-5 text-center">Livros Cadastrados</h2>
            <div class="row">
                @if (count($livros) > 0)
                    @foreach ($livros as $livro)
                        <x-card-livro :titulo="$livro->titulo" :autor="$livro->autor->nome" :imagem="'storage/' . $livro->capa" />
                    @endforeach
                @else
                    <p class="text-center">
                        <i class="bi bi-info-circle-fill mr-2"></i>
                        Nenhum livro encontrado.
                    </p>
                @endif
            </div>
        </div>
    </section>
@endsection
