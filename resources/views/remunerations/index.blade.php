@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Liste des Rémunérations</h2>

        <a href="{{ route('remunerations.create') }}" class="btn btn-primary mb-3">
            Ajouter une rémunération
        </a>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered">
            <thead>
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
                        <td>{{ $remuneration->agent->prenoms ?? '' }}</td>
                        <td>{{ $remuneration->mois }}</td>
                        <td>{{ $remuneration->annee }}</td>
                        <td>{{ number_format($remuneration->salaire_base, 0, ',', ' ') }}</td>
                        <td>
                            <a href="{{ route('remunerations.show', $remuneration) }}" class="btn btn-info btn-sm">Voir</a>
                            <a href="{{ route('remunerations.edit', $remuneration) }}"
                                class="btn btn-warning btn-sm">Modifier</a>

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
