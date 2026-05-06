<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use Illuminate\Http\Request;

class LivrosController extends Controller
{
    public function show()
    {
        $livros = Livro::all();

        return view('livros.show', compact('livros'));
    }

    public function update(Request $request, Livro $livro)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'autor_principal' => 'required|integer|exists:autor,id',
            'capa' => 'required|url',
            'destaque' => 'nullable|boolean',
        ]);

        $livro->update([
            'titulo' => $validated['titulo'],
            'autor_principal' => $validated['autor_principal'],
            'capa' => $validated['capa'],
            'destaque' => $request->boolean('destaque'),
        ]);

        return redirect()
            ->route('livros.index')
            ->with('success', "Livro \"{$livro->titulo}\" atualizado com sucesso.");
    }

    public function destroy(Livro $livro)
    {
        $titulo = $livro->titulo;
        $livro->delete();

        return redirect()
            ->route('livros.index')
            ->with('success', "Livro \"{$titulo}\" excluído com sucesso.");
    }
}
