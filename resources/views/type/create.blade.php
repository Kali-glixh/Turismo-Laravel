@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Crear Tipo de Paquete</h1>
     @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
     <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('types.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Nombre del Tipo</label>
                    <input type="text" 
                           name="name" 
                           id="name" 
                           class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name') }}" 
                           required>

                    {{-- Mostrar el error si hay --}}
                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Guardar Tipo</button>
                <a href="{{ route('vacations.index') }}" class="btn btn-secondary ms-2">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection