@extends('layouts.app')

@section('content')
<div class="container mb-5">
    <h1 class="fw-bold mb-4">
        Inicio · Mis reservas
    </h1>
    @if ($reservations->isEmpty())
        <div class="alert alert-info">
            Todavía no tienes reservas.
        </div>
    @else
    <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Paquete</th>
                        <th>Fechas</th>
                        <th>Personas</th>
                        <th>Total</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                    <tbody>
                    @foreach ($reservations as $reservation)
                        <tr>
                            <td>
                                <strong>{{ $reservation->vacation->title }}</strong>
                            </td>
                            <td>
                                {{ $reservation->start_date }} <br>
                                <small class="text-muted">
                                    hasta {{ $reservation->end_date }}
                                </small>
                            </td>
                            <td>
                                {{ $reservation->people }}
                            </td>
                            <td>
                                €{{ number_format($reservation->total_price, 2) }}
                            </td>
                            <td class="text-end">

                                <a href="{{ route('reservations.edit', $reservation) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    Editar
                                </a>

                                <form method="POST"
                                      action="{{ route('reservations.destroy', $reservation) }}"
                                      class="d-inline"
                                      onsubmit="return confirm('¿Cancelar esta reserva?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-outline-danger">
                                        Cancelar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection