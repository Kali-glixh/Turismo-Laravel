<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Reservation;
use App\Models\Vacation;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\CommentRequest;
use App\Http\Requests\TypeRequest;

class CommentController extends Controller
{
    public function store(CommentRequest $request, Vacation $vacation): RedirectResponse
    {
        $hasReservation = Reservation::where('iduser', Auth::id())
            ->where('idvacation', $vacation->id)
            ->exists();
        if (! $hasReservation) {
            return redirect()->back()->with('error', 'Solo los usuarios con reserva pueden comentar');
        }

        Comment::create([
            'iduser' => Auth::id(),
            'idvacation' => $vacation->id,
            'text' => $request->validated()['text'],
        ]);

        return redirect()->route('vacations.show', $vacation)->with('success', 'Comentario añadido correctamente');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        if (!auth()->user()->is_admin) {
            return redirect()->back()->with('error', 'No tienes permiso para eliminar este comentario');
        }

        $comment->delete();

        return redirect()->back()->with('success', 'Comentario eliminado correctamente');
    }
}

