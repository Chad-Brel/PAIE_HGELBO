<?php

namespace App\Http\Controllers;

use App\Models\Bareme;
use App\Models\Service;
use Illuminate\Http\Request;

class BaremeController extends Controller
{
    public function index()
    {
        $baremes = Bareme::with('service')->latest()->paginate(10);
        return view('baremes.index', compact('baremes'));
    }

    public function create()
    {
        $services = Service::all();
        return view('baremes.create', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required',
            'libelle' => 'required',
            'montant' => 'required|numeric',
        ]);

        Bareme::create($request->all());

        return redirect()->route('baremes.index')
                         ->with('success', 'Barème créé avec succès.');
    }

    public function edit(Bareme $bareme)
    {
        $services = Service::all();
        return view('baremes.edit', compact('bareme', 'services'));
    }

    public function update(Request $request, Bareme $bareme)
    {
        $request->validate([
            'type' => 'required',
            'libelle' => 'required',
            'montant' => 'required|numeric',
        ]);

        $bareme->update($request->all());

        return redirect()->route('baremes.index')
                         ->with('success', 'Barème mis à jour.');
    }

    public function destroy(Bareme $bareme)
    {
        $bareme->delete();

        return redirect()->route('baremes.index')
                         ->with('success', 'Barème supprimé.');
    }
}