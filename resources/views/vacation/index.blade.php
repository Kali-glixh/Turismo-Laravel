@extends('layouts.app')

@section('content')
    <div class="bg-light py-5 mb-5 text-center">
        <h1 class="display-4 fw-bold">
            Paquetes turísticos
        </h1>
        <p class="lead text-muted">
            Descubre nuestros mejores destinos y vive experiencias únicas
        </p>
    </div>
    <form method="GET" action="{{ route('vacations.index') }}" class="mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Buscar</label>
                <input type="text"
                    name="search"
                    class="form-control"
                    placeholder="Buscar por título"
                    value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">País</label>
                <select name="country" class="form-select">
                    <option value="">Todos</option>
                    @foreach ($countries as $country)
                        <option value="{{ $country }}"
                            {{ request('country') == $country ? 'selected' : '' }}>
                            {{ $country }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tipo</label>
                <select name="type" class="form-select">
                    <option value="">Todos</option>
                    @foreach ($types as $type)
                        <option value="{{ $type->id }}"
                            {{ request('type') == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Ordenar por precio</label>
                <select name="price_sort" class="form-select">
                    <option value="asc" {{ request('price_sort') == 'asc' ? 'selected' : '' }}>Más Barato</option>
                    <option value="desc" {{ request('price_sort') == 'desc' ? 'selected' : '' }}>Más Caro</option>
                </select>
            </div>
            <div class="row g-3 mt-3 text-center">
                <div class="col-md-4 mx-auto">
                    <button class="btn btn-primary w-100">Filtrar</button>
                </div>
                <div class="col-md-4 mx-auto mt-2">
                    <a href="{{ route('vacations.index') }}" class="btn btn-outline-secondary w-100">Limpiar</a>
                </div>
            </div>
        </div>
    </form>
    <div class="row g-4 mb-5">
        @foreach ($vacations as $vacation)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    @if ($vacation->photos->count())
                        <img src="{{ asset('images/' . $vacation->photos->first()->path) }}" alt="Imagen del paquete" class="card-img-top" style="height: 180px; object-fit: cover;">
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 180px;">
                            Imagen del paquete
                        </div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">
                            {{ $vacation->title }}
                        </h5>
                        <p class="card-text text-muted">
                            {{ Str::limit($vacation->description, 90) }}
                        </p>
                        

                        <p class="fw-bold mt-auto">
                            €{{ number_format($vacation->price, 2) }}
                        </p>
                        @if ($vacation->type)
                            <div class="badge bg-info text-white mb-2" style="font-size: 0.9rem; padding: 5px 10px;">
                                {{ $vacation->type->name }}
                            </div>
                        @endif
                        <a href="{{ route('vacations.show', $vacation) }}" class="btn btn-primary mt-2">
                            Ver detalles
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="d-flex justify-content-center mt-4">
        {{ $vacations->links('pagination::bootstrap-5') }}
    </div>
    @auth
        @if(auth()->user()->rol === 'admin')
            <div class="text-center mb-5">
                <a href="{{ route('vacations.create') }}"
                   class="btn btn-success btn-lg">
                    + Crear nuevo paquete
                </a>
            </div>
        @endif
    @endauth

@endsection