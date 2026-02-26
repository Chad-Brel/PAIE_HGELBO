@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Ajouter une Rémunération</h2>

        <form action="{{ route('remunerations.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Agent</label>
                <select name="agent_id" class="form-control" required>
                    <option value="">-- Choisir un agent --</option>
                    @foreach ($agents as $agent)
                        <option value="{{ $agent->id }}">
                            {{ $agent->prenoms }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Mois</label>
                <input type="text" name="mois" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Année</label>
                <input type="number" name="annee" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Salaire Base</label>
                <input type="number" step="0.01" name="salaire_base" class="form-control" required>
            </div>

            <button class="btn btn-success">Enregistrer</button>
            <a href="{{ route('remunerations.index') }}" class="btn btn-secondary">Retour</a>
        </form>
    </div>
@endsection
