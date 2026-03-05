<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'nom' => 'required|string|max:255',
        'direction_id' => 'required|exists:directions,id'
    ]);

    $service = Service::create([
        'nom' => $request->nom,
        'direction_id' => $request->direction_id
    ]);

    return response()->json($service);
}
}