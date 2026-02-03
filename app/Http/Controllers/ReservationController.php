<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Vacation;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReservationController extends Controller
{
    public function store(Request $request, Vacation $vacation): RedirectResponse
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'people'     => 'required|integer|min:1',
            'notes'      => 'nullable|string',
        ]);

        $start = Carbon::parse($request->start_date);
        $end   = Carbon::parse($request->end_date);

        $days = $start->diffInDays($end) + 1;
        $totalPrice = $days * $vacation->price * $request->people;
        
        Reservation::create([
            'iduser'      => Auth::id(),
            'idvacation'  => $vacation->id,
            'start_date'  => $request->start_date,
            'end_date'    => $request->end_date,
            'people'      => $request->people,
            'notes'       => $request->notes,
            'total_price' => $totalPrice,
        ]);

        return redirect()
            ->route('vacations.show', $vacation)
            ->with('success', 'Reserva realizada correctamente');
    }

    public function index()
    {
        $reservations = Reservation::with('vacation')
            ->where('iduser', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('reservations.index', compact('reservations'));
    }

    public function create(Vacation $vacation)
    {
        return view('reservations.create', compact('vacation'));
    }

    public function update(Request $request, Reservation $reservation): RedirectResponse
    {

        if ($reservation->iduser !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'people'     => 'required|integer|min:1',
            'notes'      => 'nullable|string',
        ]);

        $start = Carbon::parse($request->start_date);
        $end   = Carbon::parse($request->end_date);

        $days = $start->diffInDays($end) + 1;
        $vacation = $reservation->vacation;
        $totalPrice = $days * $vacation->price * $request->people;

        $reservation->update([
            'start_date'  => $request->start_date,
            'end_date'    => $request->end_date,
            'people'      => $request->people,
            'notes'       => $request->notes,
            'total_price' => $totalPrice,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Reserva actualizada correctamente');
    }

    public function edit(Reservation $reservation) {
        
        if ($reservation->iduser !== auth()->id()) {
            abort(403);
        }

        return view('reservations.edit', compact('reservation'));
    }


    public function destroy(Reservation $reservation): RedirectResponse
    {
        $reservation->delete();

        return redirect()->back();
    }
}
