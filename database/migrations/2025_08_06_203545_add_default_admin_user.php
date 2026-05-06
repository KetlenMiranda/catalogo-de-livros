<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Insere um admin padrão
        DB::table('administrador')->insert([
            'usuario'    => 'admin',
            'senha'      => Hash::make('admin'),
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Remove o admin padrão
        DB::table('administrador')
            ->where('usuario', 'admin')
            ->whereNotNull('senha')
            ->delete();
    }
};
