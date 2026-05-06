<?php

namespace App\Http\Controllers;

use App\Models\Autor;

class AutoresController extends Controller
{
    public function show()
    {
        $autores = Autor::all();

        return view('autores.show', compact('autores'));
    }
}
