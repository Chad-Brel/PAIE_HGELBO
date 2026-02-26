@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4">Créer un Barème</h2>

        <form action="{{ route('baremes.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Type</label>
                <select name="type" class="form-control" required>
                    <option value="prime">Prime</option>
                    <option value="indemnite">Indemnité</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Libellé</label>
                <input type="text" name="libelle" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Service (optionnel)</label>
                <select name="service_id" class="form-control">
                    <option value="">Global</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}">
                            {{ $service->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Montant</label>
                <input type="number" name="montant" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Périodicité</label>
                <select name="periodicite" class="form-control">
                    <option value="mensuelle">Mensuelle</option>
                    <option value="annuelle">Annuelle</option>
                    <option value="unique">Unique</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Enregistrer</button>
            <a href="{{ route('baremes.index') }}" class="btn btn-secondary">Retour</a>
        </form>
    </div>
@endsection
