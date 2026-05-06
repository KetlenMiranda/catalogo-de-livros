<?php

namespace App\Http\Controllers;

use App\Models\SobreNos;

class SobreNosController extends Controller
{
    public function index()
    {
        $texto = SobreNos::first()->texto ?? 'Conteúdo não encontrado';

        return view('sobre-nos.index', compact('texto'));
    }
}
