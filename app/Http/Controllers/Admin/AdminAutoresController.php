<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Autor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminAutoresController extends Controller
{
    /**
     * Atualiza um autor.
     */
    public function update(Request $request, Autor $autor)
    {
        $validated = $request->validate([
            'nome'   => 'required|string|max:255',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg,webp|max:2048',
        ]);

        // Se veio um novo arquivo, remove o antigo e salva o novo
        if ($request->hasFile('imagem')) {
            // apaga antigo
            Storage::disk('public')->delete($autor->imagem);
            // salva novo
            $path = $request->file('imagem')->store('autores', 'public');
            $autor->imagem = $path;
        }

        // atualiza o nome
        $autor->nome = $validated['nome'];
        $autor->save();

        return redirect()
            ->route('admin.site.index')
            ->with('success', "Autor \"{$autor->nome}\" atualizado com sucesso.");
    }

    /**
     * Remove um autor.
     */
    public function destroy(Autor $autor)
    {
        $nome = $autor->nome;

        Storage::disk('public')->delete($autor->imagem);
        $autor->delete();

        return redirect()
            ->route('admin.site.index')
            ->with('success', "Autor \"$nome\" excluído com sucesso.");
    }
}
