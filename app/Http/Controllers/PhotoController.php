<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Photo;
use App\Models\Vacation;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class PhotoController extends Controller
{
    public function store(Request $request, Vacation $vacation): RedirectResponse
    {
        Photo::create([
            'idvacation' => $vacation->id,
            'path' => 'example.jpg',
        ]);

        return redirect()->route('vacations.show', $vacation);
    }

    public function destroy(Photo $photo): RedirectResponse
    {
        $photo->delete();

        return redirect()->back();
    }
}
