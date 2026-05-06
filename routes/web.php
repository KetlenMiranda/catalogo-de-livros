<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminAutoresController;
use App\Http\Controllers\Admin\AdminCarouselController;
use App\Http\Controllers\Admin\AdminLivrosController;
use App\Http\Controllers\Admin\AdminSobreNosController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\SiteController as AdminSiteController;
use App\Http\Controllers\AutoresController;
use App\Http\Controllers\ContatoController;
use App\Http\Controllers\LivrosController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\SobreNosController;
use Illuminate\Support\Facades\Route;

Route::prefix('/')->group(function () {
    // GET
    Route::get('', [SiteController::class, 'index'])->name('site.index');
    Route::get('livros', [LivrosController::class, 'show'])->name('livros.show');
    Route::get('autores', [AutoresController::class, 'show'])->name('autores.show');
    Route::get('sobre-nos', [SobreNosController::class, 'index'])->name('sobre-nos.index');
    Route::get('contato', [ContatoController::class, 'index'])->name('contato.index');
});

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {
        // ─── rotas para quem NÃO ESTÁ logado como admin ───
        Route::middleware('guest:admin')->group(function () {
            Route::get('login', [LoginController::class, 'index'])
                ->name('login.index');
            Route::post('login', [LoginController::class, 'authenticate'])
                ->name('login.authenticate');
        });

        // ─── rotas para quem JÁ ESTÁ logado como admin ───
        Route::middleware('auth.admin')->group(function () {
            Route::get('', [AdminSiteController::class, 'index'])
                ->name('site.index');

            // POST
            Route::post('livros',  [AdminSiteController::class, 'storeLivro'])
                ->name('livros.store');
            Route::post('autores', [AdminSiteController::class, 'storeAutor'])
                ->name('autores.store');
            Route::post('carousel-hero', [AdminSiteController::class, 'storeCarouselHero'])
                ->name('carousel-hero.store');
            Route::post('logout', [AdminAuthController::class, 'logout'])
                ->name('logout');

            // PUT
            Route::put('livros/{livro}', [AdminLivrosController::class, 'update'])->name('livros.update');
            Route::put('autores/{autor}', [AdminAutoresController::class, 'update'])->name('autores.update');
            Route::put('carousel-hero/{carouselHero}', [AdminCarouselController::class, 'update'])
                ->name('carousel-hero.update');
            Route::put('sobre-nos', [AdminSobreNosController::class, 'update'])
                ->name('sobre-nos.update');

            // DELETE
            Route::delete('livros/{livro}', [AdminLivrosController::class, 'destroy'])->name('livros.destroy');
            Route::delete('autores/{autor}', [AdminAutoresController::class, 'destroy'])->name('autores.destroy');
            Route::delete('carousel-hero/{carouselHero}', [AdminCarouselController::class, 'destroy'])
                ->name('carousel-hero.destroy');
        });
    });
