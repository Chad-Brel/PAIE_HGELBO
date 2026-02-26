@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Modifier la Rémunération</h2>

        <form action="{{ route('remunerations.update', $remuneration) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Agent</label>
                <select name="agent_id" class="form-control" required>
                    @foreach ($agents as $agent)
                        <option value="{{ $agent->id }}" {{ $remuneration->agent_id == $agent->id ? 'selected' : '' }}>
                            {{ $agent->prenoms }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Mois</label>
                <input type="text" name="mois" class="form-control" value="{{ $remuneration->mois }}" required>
            </div>

            <div class="mb-3">
                <label>Année</label>
                <input type="number" name="annee" class="form-control" value="{{ $remuneration->annee }}" required>
            </div>

            <div class="mb-3">
                <label>Salaire Base</label>
                <input type="number" step="0.01" name="salaire_base" class="form-control"
                    value="{{ $remuneration->salaire_base }}" required>
            </div>

            <button class="btn btn-primary">Mettre à jour</button>
            <a href="{{ route('remunerations.index') }}" class="btn btn-secondary">Retour</a>
        </form>
    </div>
@endsection
