<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Autor;
use App\Models\CarouselHero;
use App\Models\Livro;
use App\Models\SobreNos;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function index()
    {
        $livros = Livro::all();
        $autores = Autor::all();
        $sobreNos = SobreNos::firstOrCreate([], ['texto' => '']);
        $carouselHeroes = CarouselHero::all();

        return view('admin.site.index', compact('livros', 'autores', 'sobreNos', 'carouselHeroes'));
    }

    public function storeLivro(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'autor_principal' => 'required|integer|exists:autor,id',
            'capa' => 'required|image|mimes:jpg,jpeg,png,gif|dimensions:max_width=2000,max_height=2000',
            'destaque' => 'nullable|boolean',
        ]);

        $path = $request->file('capa')->store('livros', 'public');

        $livro = Livro::create([
            'titulo' => $validated['titulo'],
            'autor_principal' => $validated['autor_principal'],
            'capa' => $path,
            'destaque' => $request->boolean('destaque'),
        ]);

        return redirect()
            ->route('admin.site.index')
            ->with('success', 'Livro "' . $livro->titulo . '" criado com sucesso.');
    }

    public function storeAutor(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'imagem' => 'required|image|mimes:jpg,jpeg,png,gif|dimensions:max_width=2000,max_height=2000',
        ]);

        $path = $request->file('imagem')->store('autores', 'public');

        $autor = Autor::create([
            'nome'   => $validated['nome'],
            'imagem' => $path,
        ]);

        return redirect()
            ->route('admin.site.index')
            ->with('success', "Autor \"{$autor->nome}\" criado com sucesso.");
    }

    public function storeCarouselHero(Request $request)
    {
        $validated = $request->validate([
            'imagem' => 'required|image|mimes:jpg,jpeg,png,gif,svg,webp|max:2048',
        ]);

        $path = $request->file('imagem')->store('carousel_hero', 'public');

        CarouselHero::create([
            'imagem' => $path,
        ]);

        return redirect()
            ->route('admin.site.index')
            ->with('success', 'Imagem adicionada ao Carousel Hero com sucesso.');
    }
}
