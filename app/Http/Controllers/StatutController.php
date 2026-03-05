<?php

namespace App\Http\Controllers;

use App\Models\Statut;
use Illuminate\Http\Request;

class StatutController extends Controller
{
    public function index()
    {
        $statuts = Statut::orderBy('nom')->get();
        return view('statuts.index', compact('statuts'));
    }

    public function create()
    {
        return view('statuts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:statuts,nom',
        ]);

        Statut::create($request->all());

        return redirect()->route('statuts.index')
            ->with('success', 'Statut créé avec succès.');
    }

    public function show(Statut $statut)
    {
        return view('statuts.show', compact('statut'));
    }

    public function edit(Statut $statut)
    {
        return view('statuts.edit', compact('statut'));
    }

    public function update(Request $request, Statut $statut)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:statuts,nom,' . $statut->id,
        ]);

        $statut->update($request->all());

        return redirect()->route('statuts.index')
            ->with('success', 'Statut modifié avec succès.');
    }

    public function destroy(Statut $statut)
    {
        $statut->delete();

        return redirect()->route('statuts.index')
            ->with('success', 'Statut supprimé avec succès.');
    }
}