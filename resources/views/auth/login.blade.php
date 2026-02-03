@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">

        <div class="card shadow-sm mt-5">
            <div class="card-body">

                <h1 class="fw-bold text-center mb-4">
                    Iniciar sesión
                </h1>
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email') }}"
                               required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password"
                               name="password"
                               class="form-control"
                               required>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox"
                               name="remember"
                               class="form-check-input"
                               id="remember">
                        <label class="form-check-label" for="remember">
                            Recuérdame
                        </label>
                    </div>

                    <button class="btn btn-primary w-100">
                        Entrar
                    </button>
                </form>
                <div class="text-center mt-3">
                    <a href="{{ route('register') }}">
                        ¿No tienes cuenta? Regístrate
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection