@extends('adminlte::page')

@section('title', 'Bulletins de paie')

@section('content_header')
    <h1>Liste des bulletins de paie</h1>
@stop

@section('content')

    <a href="{{ route('bulletins.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Nouveau bulletin
    </a>

    <div class="card">
        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-hover">
                <thead class="bg-light">
                    <tr>
                        <th>#</th>
                        <th>Agent</th>
                        <th>Mois</th>
                        <th>Salaire Base</th>
                        <th>Primes</th>
                        <th>Net à payer</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($paies as $paie)
                        <tr>
                            <td>{{ $paie->id }}</td>
                            <td>{{ $paie->agent->nom ?? '-' }}</td>
                            <td>{{ $paie->mois }}</td>
                            <td>{{ number_format($paie->salaire_base, 0, ',', ' ') }}</td>
                            <td>{{ number_format($paie->primes, 0, ',', ' ') }}</td>
                            <td>
                                <strong>
                                    {{ number_format($paie->net_a_payer, 0, ',', ' ') }}
                                </strong>
                            </td>
                            <td>
                                <a href="{{ route('bulletins.show', $paie->id) }}" class="btn btn-sm btn-info">
                                    Voir
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Aucun bulletin enregistré
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $paies->links() }}
    </div>

@stop
