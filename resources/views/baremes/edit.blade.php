@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4">Modifier le Barème</h2>

        <form action="{{ route('baremes.update', $bareme) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Type</label>
                <select name="type" class="form-control" required>
                    <option value="prime" {{ $bareme->type == 'prime' ? 'selected' : '' }}>Prime</option>
                    <option value="indemnite" {{ $bareme->type == 'indemnite' ? 'selected' : '' }}>Indemnité</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Libellé</label>
                <input type="text" name="libelle" class="form-control" value="{{ $bareme->libelle }}" required>
            </div>

            <div class="mb-3">
                <label>Service (optionnel)</label>
                <select name="service_id" class="form-control">
                    <option value="">Global</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}" {{ $bareme->service_id == $service->id ? 'selected' : '' }}>
                            {{ $service->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Montant</label>
                <input type="number" name="montant" value="{{ $bareme->montant }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Périodicité</label>
                <select name="periodicite" class="form-control">
                    <option value="mensuelle" {{ $bareme->periodicite == 'mensuelle' ? 'selected' : '' }}>Mensuelle</option>
                    <option value="annuelle" {{ $bareme->periodicite == 'annuelle' ? 'selected' : '' }}>Annuelle</option>
                    <option value="unique" {{ $bareme->periodicite == 'unique' ? 'selected' : '' }}>Unique</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Mettre à jour</button>
            <a href="{{ route('baremes.index') }}" class="btn btn-secondary">Retour</a>
        </form>
    </div>
@endsection
