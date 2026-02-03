<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Vacation;
use App\Models\Photo;
use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\VacationRequest;
use App\Http\Requests\TypeRequest;


class VacationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Vacation::with('type');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }

        if ($request->filled('type')) {
            $query->where('idtype', $request->type);
        }

        if ($request->has('price_sort') && in_array($request->price_sort, ['asc', 'desc'])) {
            $query->orderBy('price', $request->price_sort);
        }

        $vacations = $query
            ->orderBy('created_at', 'desc')
            ->paginate(6)
            ->withQueryString();
        
        $countries = Vacation::select('country')->distinct()->orderBy('country')->pluck('country');
        $types = Type::all();

        return view('vacation.index', compact('vacations', 'countries', 'types'));
    }

    public function create(): View
    {
        $types = Type::all();

        return view('vacation.create', compact('types'));
    }

    public function store(VacationRequest $request): RedirectResponse
    {
        $vacation = Vacation::create($request->validated());

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('vacations', 'public');

            Photo::create([
                'idvacation' => $vacation->id,
                'path' => $path,
            ]);
        }

        return redirect()->route('vacations.index');
    }

    public function show(Vacation $vacation): View
    {
        return view('vacation.show', compact('vacation'));
    }

    public function edit(Vacation $vacation): View
    {
        $types = Type::all();

        return view('vacation.edit', compact('vacation', 'types'));
    }

    public function update(VacationRequest $request, Vacation $vacation): RedirectResponse
    {
        $vacation->update($request->validated());

        return redirect()->route('vacations.index');
    }

    public function destroy(Vacation $vacation): RedirectResponse
    {
        $vacation->delete();

        return redirect()->route('vacations.index');
    }
}
