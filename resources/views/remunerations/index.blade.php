@extends('layouts.app')

@section('content')
    <div class="container">

        <h2 class="mb-4">Liste des Rémunérations</h2>

        {{-- 🔥 Bouton génération globale --}}
        <form action="{{ route('remunerations.generer.tous') }}" method="POST">
            @csrf
            <button class="btn btn-success mb-3">
                <i class="fas fa-cogs"></i> Générer la paie du mois
            </button>
        </form>

        <a href="{{ route('remunerations.create') }}" class="btn btn-primary mb-3">
            Ajouter une rémunération
        </a>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Agent</th>
                    <th>Mois</th>
                    <th>Année</th>
                    <th>Salaire Base</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($remunerations as $remuneration)
                    <tr>
                        <td>
                            {{ $remuneration->agent->prenoms ?? '' }}
                            {{ $remuneration->agent->nom ?? '' }}
                        </td>
                        <td>{{ $remuneration->mois }}</td>
                        <td>{{ $remuneration->annee }}</td>
                        <td>{{ number_format($remuneration->salaire_base, 0, ',', ' ') }}</td>
                        <td>

                            {{-- Voir --}}
                            <a href="{{ route('remunerations.show', $remuneration) }}" class="btn btn-info btn-sm">
                                Voir
                            </a>

                            {{-- Modifier --}}
                            <a href="{{ route('remunerations.edit', $remuneration) }}" class="btn btn-warning btn-sm">
                                Modifier
                            </a>

                            {{-- 🔥 Générer pour cet agent --}}
                            <form action="{{ route('remunerations.generer.agent', $remuneration->agent->id) }}"
                                method="POST" style="display:inline;">
                                @csrf
                                <button class="btn btn-primary btn-sm">
                                    Générer
                                </button>
                            </form>

                            {{-- Bulletin --}}
                            <a href="{{ route('remunerations.bulletin', $remuneration->id) }}"
                                class="btn btn-secondary btn-sm">
                                Bulletin
                            </a>

                            {{-- Supprimer --}}
                            <form action="{{ route('remunerations.destroy', $remuneration) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">
                                    Supprimer
                                </button>
                            </form>

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $remunerations->links() }}

    </div>
@endsection
