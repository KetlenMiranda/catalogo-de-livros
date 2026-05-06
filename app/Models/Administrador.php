<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Administrador extends Authenticatable
{
    protected $table = 'administrador';
    protected $fillable = ['usuario', 'senha'];
    protected $hidden = ['senha'];

    public $timestamps = false;

    public function getAuthPassword()
    {
        return $this->senha;
    }
}
