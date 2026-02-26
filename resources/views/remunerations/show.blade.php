@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Détails de la Rémunération</h2>

        <div class="card">
            <div class="card-body">
                <p><strong>Agent :</strong> {{ $remuneration->agent->prenoms ?? '' }}</p>
                <p><strong>Mois :</strong> {{ $remuneration->mois }}</p>
                <p><strong>Année :</strong> {{ $remuneration->annee }}</p>
                <p><strong>Salaire Base :</strong>
                    {{ number_format($remuneration->salaire_base, 0, ',', ' ') }}
                </p>
            </div>
        </div>

        <a href="{{ route('remunerations.index') }}" class="btn btn-secondary mt-3">
            Retour
        </a>
    </div>
@endsection
