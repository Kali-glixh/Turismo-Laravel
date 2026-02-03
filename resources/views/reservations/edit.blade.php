@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="mb-4">Editar reserva</h1>
        <div class="card">
            <div class="card-body">
                <form id="reservation-edit-form"
                    data-price="{{ $reservation->vacation->price }}"
                    action="{{ route('reservations.update', $reservation) }}"
                    method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="start_date" class="form-label">Fecha inicio</label>
                        <input type="date" name="start_date" id="start_date"
                            class="form-control"
                            value="{{ $reservation->start_date }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="end_date" class="form-label">Fecha fin</label>
                        <input type="date" name="end_date" id="end_date"
                            class="form-control"
                            value="{{ $reservation->end_date }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="people" class="form-label">Número de personas</label>
                        <input type="number" name="people" id="people"
                            class="form-control"
                            value="{{ $reservation->people }}"
                            min="1" required>
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notas</label>
                        <textarea name="notes" id="notes"
                                class="form-control"
                                rows="3">{{ $reservation->notes }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nuevo precio total estimado</label>
                        <div class="fw-bold fs-5">
                            <span id="total-price">
                                {{ number_format($reservation->total_price, 2) }}
                            </span> €
                        </div>
                    </div>
                    <div class="d-flex justify-content-end">
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary me-2">
                        Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Guardar cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="{{ asset('js/contador-precios.js') }}"></script>
@endsection