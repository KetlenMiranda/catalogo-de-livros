<?php

namespace App\Http\Controllers;

use App\Models\CarouselHero;
use App\Models\Livro;

class SiteController extends Controller
{
    public function index()
    {
        $livros_destaque = Livro::where('destaque', true)->get();

        $carouselHeroes = CarouselHero::all();

        return view('site.index', compact('livros_destaque', 'carouselHeroes'));
    }
}
