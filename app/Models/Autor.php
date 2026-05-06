<?php
// app/Models/Autor.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Autor extends Model
{
    use HasFactory;

    protected $id = 'id';
    protected $table = 'autor';
    public $timestamps = false;

    protected $fillable = [
        'nome',
        'imagem',
    ];

    public function livros()
    {
        return $this->hasMany(Livro::class, 'autor_principal');
    }
}
