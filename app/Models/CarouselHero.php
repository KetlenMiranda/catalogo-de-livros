<?php
// app/Models/CarouselHero.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CarouselHero extends Model
{
    use HasFactory;

    protected $table = 'carousel_hero';
    public $timestamps = false;

    protected $fillable = [
        'imagem',
    ];
}
