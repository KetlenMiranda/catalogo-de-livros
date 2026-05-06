<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class AuthenticateAdmin extends Middleware
{
    /**
     * Força o uso do guard "admin".
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  array<string>  $guards
     * @return void
     */
    protected function authenticate($request, array $guards)
    {
        parent::authenticate($request, ['admin']);
    }

    /**
     * Define para onde redirecionar quem não estiver autenticado.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            return route('admin.login.index');
        }
    }
}
