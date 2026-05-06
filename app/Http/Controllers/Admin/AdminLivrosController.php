<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Livro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminLivrosController extends Controller
{
    public function update(Request $request, Livro $livro)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'autor_principal' => 'required|integer|exists:autor,id',
            'capa' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg,webp|max:2048',
            'destaque' => 'nullable|boolean',
        ]);

        // Monta os dados que serão atualizados
        $data = [
            'titulo' => $validated['titulo'],
            'autor_principal' => $validated['autor_principal'],
            'destaque' => $request->boolean('destaque'),
        ];

        // Se veio um novo arquivo, apagamos o antigo e salvamos o novo
        if ($request->hasFile('capa')) {
            // deleta a capa antiga (se existir)
            Storage::disk('public')->delete($livro->capa);

            // armazena a nova e guarda o caminho
            $path = $request->file('capa')->store('livros', 'public');

            // adiciona ao array de atualização
            $data['capa'] = $path;
        }

        $livro->update($data);

        return redirect()
            ->route('admin.site.index')
            ->with('success', "Livro \"{$livro->titulo}\" atualizado com sucesso.");
    }

    public function destroy(Livro $livro)
    {
        $titulo = $livro->titulo;
        $livro->delete();

        return redirect()
            ->route('admin.site.index')
            ->with('success', "Livro \"{$titulo}\" excluído com sucesso.");
    }
}
