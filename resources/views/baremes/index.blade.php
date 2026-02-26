@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4">Liste des Barèmes</h2>

        <a href="{{ route('baremes.create') }}" class="btn btn-primary mb-3">
            + Nouveau Barème
        </a>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Libellé</th>
                    <th>Service</th>
                    <th>Montant</th>
                    <th>Périodicité</th>
                    <th width="150">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($baremes as $bareme)
                    <tr>
                        <td>{{ ucfirst($bareme->type) }}</td>
                        <td>{{ $bareme->libelle }}</td>
                        <td>{{ $bareme->service->nom ?? 'Global' }}</td>
                        <td>{{ number_format($bareme->montant, 0, ',', ' ') }}</td>
                        <td>{{ ucfirst($bareme->periodicite) }}</td>
                        <td>
                            <a href="{{ route('baremes.edit', $bareme) }}" class="btn btn-sm btn-warning">
                                Modifier
                            </a>

                            <form action="{{ route('baremes.destroy', $bareme) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Supprimer ce barème ?')">
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Aucun barème trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $baremes->links() }}
    </div>
@endsection
