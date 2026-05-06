<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Livro;
use App\Models\SobreNos;
use Illuminate\Http\Request;

class AdminSobreNosController extends Controller
{
    public function update(Request $request)
    {
        $data = $request->validate([
            'texto' => 'required|string',
        ]);

        $sobreNos = SobreNos::firstOrCreate([], ['texto' => '']);
        $sobreNos->texto = $data['texto'];
        $sobreNos->save();

        return redirect()
            ->route('admin.site.index')
            ->with('success', 'Conteúdo de Sobre Nós atualizado com sucesso.');
    }
}
