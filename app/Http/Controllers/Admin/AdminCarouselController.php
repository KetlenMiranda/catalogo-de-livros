<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarouselHero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminCarouselController extends Controller
{
    /**
     * Atualiza uma imagem do carousel.
     */
    public function update(Request $request, CarouselHero $carouselHero)
    {
        $validated = $request->validate([
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg,webp|max:2048',
        ]);

        if ($request->hasFile('imagem')) {
            Storage::disk('public')->delete($carouselHero->imagem);
            $path = $request->file('imagem')->store('carousel_hero', 'public');
            $carouselHero->imagem = $path;
            $carouselHero->save();
        }

        return redirect()
            ->route('admin.site.index')
            ->with('success', 'Imagem do Carousel atualizada com sucesso.');
    }

    /**
     * Remove uma imagem do carousel.
     */
    public function destroy(CarouselHero $carouselHero)
    {
        Storage::disk('public')->delete($carouselHero->imagem);
        $carouselHero->delete();

        return redirect()
            ->route('admin.site.index')
            ->with('success', 'Imagem do Carousel excluída com sucesso.');
    }
}
