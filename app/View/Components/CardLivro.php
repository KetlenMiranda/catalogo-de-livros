<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CardLivro extends Component
{
    public string $titulo;
    public string $autor;
    public string $imagem;

    /**
     * Create a new component instance.
     *
     * @param  string  $titulo
     * @param  string  $autor
     */
    public function __construct(string $titulo, string $autor, string $imagem)
    {
        $this->titulo = $titulo;
        $this->autor  = $autor;
        $this->imagem = $imagem;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.card-livro');
    }
}
