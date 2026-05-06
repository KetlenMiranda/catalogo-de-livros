@extends('layout.index')

@section('titulo', 'Autores Cadastrados')

@section('content')
    <!-- Livros em destaque -->
    <section class="py-5">
        <div class="container">
            <h2 class="display-5 m-5 text-center">Autores Cadastrados</h2>
            <div class="row">
                @if (count($autores) > 0)
                    @foreach ($autores as $autor)
                        <x-card-autor :autor="$autor->nome" :imagem="$autor->imagem" />
                    @endforeach
                @else
                    <p class="text-center">
                        <i class="bi bi-info-circle-fill mr-2"></i>
                        Nenhum autor encontrado.
                    </p>
                @endif
            </div>
        </div>
    </section>
@endsection
