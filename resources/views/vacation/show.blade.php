@extends('layouts.app')

@section('content')
    @if ($vacation->photos->count())
        <div class="mb-5">
            <img src="{{ asset('storage/' . $vacation->photos->first()->path) }}"
                class="img-fluid w-100 rounded"
                style="max-height: 300px; object-fit: cover;"
                alt="Imagen del paquete">
        </div>
    @else
        <div class="bg-secondary text-white text-center d-flex align-items-center justify-content-center mb-5"
            style="height: 300px;">
            <h2 class="fw-bold">Paquete sin imagen</h2>
        </div>
    @endif
    <div class="row mb-5">
        <div class="col-md-8">
            <h1 class="fw-bold mb-3">
                {{ $vacation->title }}
            </h1>

            <p class="text-muted">
                {{ $vacation->description }}
            </p>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <p><strong>País:</strong> {{ $vacation->country }}</p>
                    <p><strong>Tipo:</strong> {{ $vacation->type->name }}</p>
                    <p class="fs-4 fw-bold">
                        €{{ number_format($vacation->price, 2) }}
                    </p>
                    @auth
                        @if(auth()->user()->rol === 'user' || auth()->user()->rol === 'advanced')
                            <a href="{{ route('reservations.create', $vacation) }}" class="btn btn-primary w-100">
                                Reservar ahora
                            </a>
                        @else
                            <div class="alert alert-info mt-3">
                                Solo los usuarios pueden reservar
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary w-100">
                            Inicia sesión para reservar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
    <div class="mb-5">
        <h3 class="fw-bold mb-3">Comentarios</h3>

        @auth
            <form method="POST" action="{{ route('comments.store', $vacation) }}" class="mb-4">
                @csrf
                <input type="hidden" name="vacation_id" value="{{ $vacation->id }}">

                <div class="mb-3">
                    <textarea name="text" class="form-control @error('text') is-invalid @enderror" rows="3" placeholder="Escribe tu comentario..."></textarea>
                    @error('text')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button class="btn btn-success">
                    Añadir comentario
                </button>
            </form>
        @else
            <div class="alert alert-secondary">
                Inicia sesión para comentar
            </div>
        @endauth

        @foreach ($vacation->comments as $comment)
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold mb-0">{{ $comment->user->name }}</h6>
                        <small class="text-muted">
                            {{ $comment->created_at->format('d/m/Y H:i') }}
                        </small>
                    </div>
                    <p class="mt-2">
                        {{ $comment->text }}
                    </p>

                    @auth
                        @if(auth()->user()->is_admin)
                            <div class="d-flex justify-content-end">
                                <!-- Asegúrate de que cada formulario tenga un ID único -->
                                <form action="{{ route('comments.destroy', $comment) }}" method="POST" class="d-inline" id="delete-form-{{ $comment->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete({{ $comment->id }})">Borrar</button>
                                </form>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
        @endforeach
    </div>
    <a href="{{ route('vacations.index') }}" class="btn btn-link">
        ← Volver a paquetes
    </a>
@endsection

@section('scripts')
    <script>
        function confirmDelete(commentId) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡Este comentario será eliminado permanentemente!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '¡Sí, eliminarlo!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + commentId).submit();
                }
            });
        }
    </script>
@endsection
