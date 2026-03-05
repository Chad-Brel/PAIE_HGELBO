<?php

namespace App\Http\Controllers;

use App\Models\PositionAdministrative;
use Illuminate\Http\Request;

class PositionAdministrativeController extends Controller
{
    public function index()
    {
        $positions = PositionAdministrative::orderBy('nom')->get();
        return view('position_administratives.index', compact('positions'));
    }

    public function create()
    {
        return view('position_administratives.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:position_administratives,nom',
        ]);

        PositionAdministrative::create($request->all());

        return redirect()->route('position-administratives.index')
            ->with('success', 'Position créée avec succès.');
    }

    public function show(PositionAdministrative $positionAdministrative)
    {
        return view('position_administratives.show', compact('positionAdministrative'));
    }

    public function edit(PositionAdministrative $positionAdministrative)
    {
        return view('position_administratives.edit', compact('positionAdministrative'));
    }

    public function update(Request $request, PositionAdministrative $positionAdministrative)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:position_administratives,nom,' . $positionAdministrative->id,
        ]);

        $positionAdministrative->update($request->all());

        return redirect()->route('position-administratives.index')
            ->with('success', 'Position modifiée avec succès.');
    }

    public function destroy(PositionAdministrative $positionAdministrative)
    {
        $positionAdministrative->delete();

        return redirect()->route('position-administratives.index')
            ->with('success', 'Position supprimée avec succès.');
    }
}