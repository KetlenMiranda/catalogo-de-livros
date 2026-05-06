<?php
// app/Models/Livro.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Livro extends Model
{
    use HasFactory;

    protected $table = 'livro';
    public $timestamps = false;

    protected $fillable = [
        'titulo',
        'autor_principal',
        'capa',      // URL da capa
        'destaque',
    ];

    protected $casts = [
        'destaque' => 'boolean',
    ];

    public function autor()
    {
        return $this->belongsTo(Autor::class, 'autor_principal');
    }
}
