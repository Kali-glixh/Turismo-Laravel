@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card shadow-sm mt-5">
            <div class="card-body text-center">

                <h1 class="fw-bold mb-3">
                    Verifica tu correo
                </h1>
                <p class="text-muted mb-4">
                    Te hemos enviado un enlace de verificación a tu correo electrónico.
                    Debes confirmarlo antes de continuar.
                </p>
                @if (session('status') === 'verification-link-sent')
                    <div class="alert alert-success">
                        Se ha enviado un nuevo enlace de verificación.
                    </div>
                @endif
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button class="btn btn-primary">
                        Reenviar email de verificación
                    </button>
                </form>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button class="btn btn-link">
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection