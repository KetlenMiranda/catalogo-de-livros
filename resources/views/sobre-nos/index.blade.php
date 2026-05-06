@extends('layout.index')

@section('titulo', 'Sobre Nós')

@section('content')
    <!-- Livros em destaque -->
    <section class="py-5">
        <div class="container">
            <h1 class="display-5 m-5 text-center">Sobre Nós</h1>

            {!! nl2br(e($texto)) !!}
        </div>
    </section>
@endsection
