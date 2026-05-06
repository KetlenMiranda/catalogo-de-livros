@extends('layout.index')

@section('titulo', 'Catálogo de Livros')

@section('content')
    <div class="container-fluid p-0">

        <!-- Carousel -->
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
            <!-- Indicadores -->
            <div class="carousel-indicators">
                @foreach ($carouselHeroes as $key => $imagem)
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $key }}"
                        class="{{ $key === 0 ? 'active' : '' }}" @if ($key === 0) aria-current="true" @endif
                        aria-label="Slide {{ $key + 1 }}"></button>
                @endforeach
                @if (count($carouselHeroes) === 0)
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"
                        aria-current="true" aria-label="Slide 1"></button>
                @endif
            </div>

            <!-- Slides -->
            <div class="carousel-inner">
                @if (count($carouselHeroes) > 0)
                    @foreach ($carouselHeroes as $key => $imagem)
                        <div class="carousel-item {{ $key === 0 ? 'active' : '' }}">
                            <img src="{{ asset('storage/' . $imagem->imagem) }}" class="d-block w-100 min-vh-100"
                                alt="Slide {{ $key + 1 }}">
                        </div>
                    @endforeach
                @else
                    <div class="carousel-item active">
                        <img src="{{ asset('img/carousel.png') }}" class="d-block w-100 min-vh-100" alt="Primeiro slide">
                    </div>
                @endif
            </div>

            <!-- Controles -->
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Próximo</span>
            </button>
        </div>

        <!-- Livros em destaque -->
        <section class="py-5">
            <div class="container">
                <h2 class="display-5 m-5 text-center">Livros em Destaque</h2>
                <div class="row">
                    @if (count($livros_destaque) > 0)
                        @foreach ($livros_destaque as $livro)
                            <x-card-livro :titulo="$livro->titulo" :autor="$livro->autor->nome" :imagem="'storage/' . $livro->capa" />
                        @endforeach
                    @else
                        <p class="text-center">
                            <i class="bi bi-info-circle-fill mr-2"></i>
                            Nenhum livro em destaque encontrado.
                        </p>
                    @endif
                </div>
            </div>
    </div>
    </section>
    </div>
@endsection
