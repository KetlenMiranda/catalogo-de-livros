<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CardAutor extends Component
{
    public string $autor;
    public string $imagem;

    /**
     * Create a new component instance.
     */
    public function __construct($autor, $imagem)
    {
        $this->autor = $autor;
        $this->imagem = $imagem;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.card-autor');
    }
}
