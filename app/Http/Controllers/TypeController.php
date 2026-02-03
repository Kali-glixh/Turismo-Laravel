<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Type;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\TypeRequest;


class TypeController extends Controller
{
    public function index(Request $request): View
    {
        $types = Type::all();

        return view('type.index', compact('types'));
    }

    public function show(Request $request, Type $type): View
    {
        return view('type.show', compact('type'));
    }

    public function create(): View
    {
        return view('type.create');
    }

    public function store(TypeRequest $request): RedirectResponse
    {
        Type::create($request->validated());

        return redirect()->route('types.index');
    }

    public function edit(Type $type): View
    {
        return view('type.edit', compact('type'));
    }

    public function update(TypeRequest $request, Type $type): RedirectResponse
    {
        $type->update([
            $request->validated()
        ]);

        return redirect()->route('types.index');
    }

    public function destroy(Type $type): RedirectResponse
    {
        $type->delete();

        return redirect()->route('types.index');
    }
}
