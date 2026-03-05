<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LISTE DES GRADES
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $grades = Grade::latest()->paginate(10);
        return view('grades.index', compact('grades'));
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE DE CREATION
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        return view('grades.create');
    }

    /*
    |--------------------------------------------------------------------------
    | ENREGISTREMENT (AJAX COMPATIBLE)
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:grades,nom'
        ]);

        $grade = Grade::create([
            'nom' => $request->nom
        ]);

        return response()->json($grade);
    }

    /*
    |--------------------------------------------------------------------------
    | SUPPRESSION
    |--------------------------------------------------------------------------
    */
    public function destroy(Grade $grade)
    {
        $grade->delete();

        return redirect()
            ->route('grades.index')
            ->with('success', 'Grade supprimé.');
    }
}