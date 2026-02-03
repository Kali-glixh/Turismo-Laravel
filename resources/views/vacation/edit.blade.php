@extends('layouts.app');

@section('content')
    <h1 class="fw-bold mb-4">Editar paquete</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('vacations.update', $vacation) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text"
                   name="title"
                   class="form-control"
                   value="{{ old('title', $vacation->title) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="description"
                      rows="4"
                      class="form-control">{{ old('description', $vacation->description) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Precio</label>
            <input type="number"
                   step="0.01"
                   name="price"
                   class="form-control"
                   value="{{ old('price', $vacation->price) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">País</label>
            <input type="text"
                   name="country"
                   class="form-control"
                   value="{{ old('country', $vacation->country) }}">
        </div>
        <div class="mb-4">
            <label class="form-label">Tipo</label>
            <select name="idtype" class="form-select">
                <option value="">Selecciona un tipo</option>
                @foreach ($types as $type)
                    <option value="{{ $type->id }}"
                        {{ old('idtype', $vacation->idtype) == $type->id ? 'selected' : '' }}>
                        {{ $type->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-success">
            Actualizar paquete
        </button>

        <a href="{{ route('vacations.index') }}" class="btn btn-link">
            Cancelar
        </a>
    </form>
@endsection