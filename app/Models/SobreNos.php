<?php
// app/Models/SobreNos.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SobreNos extends Model
{
    protected $table = 'sobre_nos';
    public $timestamps = false;

    protected $fillable = [
        'texto',
    ];
}
