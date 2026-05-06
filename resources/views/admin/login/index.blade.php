@extends('admin.layout.login')

@section('titulo', 'Login - Administração')

@section('content')
    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="card col-md-6 col-lg-3 col-11 p-4 shadow-lg border-0">
            <h3 class="text-center mb-4 display-6">Login</h3>

            <form method="POST" action="" class="form-login">
                @csrf
                <div class="form-group mb-3">
                    <label class="form-label" for="usuario">Usuário</label>
                    <input id="usuario" name="usuario" type="text" class="form-control" value="{{ old('usuario') }}"
                        placeholder="Digite seu usuário" required>
                    @error('usuario')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="form-label" for="senha">Senha</label>
                    <input id="senha" name="senha" type="password" class="form-control" placeholder="Digite sua senha"
                        required>
                    @error('senha')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="d-grid gap-2 d-block pt-3">
                    <button type="submit" class="btn btn-primary">Entrar</button>
                    <button type="reset" class="btn btn-secondary">Limpar</button>
                </div>
            </form>
        </div>
    </div>
@endsection
