@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Reservar paquete</h1>
    <div class="card">
        <div class="card-body">
            <form id="reservation-form"
                  data-price="{{ $vacation->price }}"
                  action="{{ route('reservations.store', $vacation) }}"
                  method="POST">
                @csrf
                <div class="mb-3">
                    <label for="start_date" class="form-label">Fecha inicio</label>
                    <input type="date" name="start_date" id="start_date"
                           class="form-control"
                           value="{{ old('start_date') }}" required>
                </div>
                <div class="mb-3">
                    <label for="end_date" class="form-label">Fecha fin</label>
                    <input type="date" name="end_date" id="end_date"
                           class="form-control"
                           value="{{ old('end_date') }}" required>
                </div>
                <div class="mb-3">
                    <label for="people" class="form-label">Número de personas</label>
                    <input type="number" name="people" id="people"
                           class="form-control"
                           value="{{ old('people', 1) }}"
                           min="1" required>
                </div>
                <div class="mb-3">
                    <label for="notes" class="form-label">Datos a tener en cuenta</label>
                    <textarea name="notes" id="notes"
                              class="form-control"
                              rows="3">{{ old('notes') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Precio total estimado</label>
                    <div class="fw-bold fs-5">
                        <span id="total-price">0.00</span> €
                    </div>
                </div>
                <div class="d-flex justify-content-end">
                    <a href="{{ url()->previous() }}" class="btn btn-secondary me-2">
                        Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Confirmar reserva
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="{{ asset('js/contador-precios.js') }}"></script>
@endsection