@extends('admin.layout.index')

@section('titulo', 'Área Administrativa')

@section('content')
    @include('admin.site.includes.sobre-nos')
    @include('admin.site.includes.carousel-hero')
    @include('admin.site.includes.autores')
    @include('admin.site.includes.livros')
@endsection
