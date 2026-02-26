@extends('adminlte::page')

@section('title', 'Liste des Agents')

@section('content_header')
    <h1 class="m-0 text-dark">Gestion des Agents</h1>
@stop

@section('content')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">Liste complète des Agents</h3>

            <a href="{{ route('agents.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Ajouter
            </a>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped table-sm">
                <thead class="thead-dark">
                    <tr>
                        <th>Photo</th>
                        <th>ID</th>
                        <th>Matricule</th>
                        <th>Nom Complet</th>
                        <th>Date Naissance</th>
                        <th>Téléphone</th>
                        <th>Email</th>
                        <th>Adresse</th>
                        <th>Poste</th>
                        <th>Catégorie</th>
                        <th>Grade</th>
                        <th>Echelon</th>
                        <th>Indice</th>
                        <th>Salaire</th>
                        <th>Service</th>
                        <th>Direction</th>
                        <th>Mode Paiement</th>
                        <th width="180">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($agents as $agent)
                        <tr>

                            {{-- PHOTO --}}
                            <td class="text-center">
                                @if ($agent->photo)
                                    <img src="{{ asset('storage/' . $agent->photo) }}" alt="photo" width="55"
                                        height="55" style="object-fit:cover;border-radius:50%;border:1px solid #ddd;">
                                @else
                                    <img src="{{ asset('images/default-avatar.png') }}" alt="default" width="55"
                                        height="55" style="object-fit:cover;border-radius:50%;border:1px solid #ddd;">
                                @endif
                            </td>

                            <td>{{ $agent->id }}</td>
                            <td>{{ $agent->matricule }}</td>
                            <td>{{ $agent->nom }} {{ $agent->prenoms }}</td>
                            <td>{{ $agent->date_naissance?->format('d/m/Y') }}</td>
                            <td>{{ $agent->telephone }}</td>
                            <td>{{ $agent->email }}</td>
                            <td>{{ $agent->adresse }}</td>
                            <td>{{ $agent->poste }}</td>
                            <td>{{ $agent->categorie }}</td>
                            <td>{{ $agent->grade }}</td>
                            <td>{{ $agent->echelon }}</td>
                            <td>{{ $agent->indice }}</td>
                            <td><strong>{{ number_format($agent->salaire_base, 0, ',', ' ') }} FCFA</strong></td>
                            <td>{{ $agent->service->nom ?? '-' }}</td>
                            <td>{{ $agent->direction->nom ?? '-' }}</td>
                            <td>{{ $agent->mode_paiement }}</td>

                            {{-- ACTIONS --}}
                            <td class="text-center">

                                {{-- Modifier --}}
                                <a href="{{ route('agents.edit', $agent->id) }}" class="btn btn-warning btn-sm"
                                    title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>

                                {{-- PDF Bulletin --}}
                                <a href="{{ route('agents.bulletin', $agent->id) }}" class="btn btn-danger btn-sm"
                                    target="_blank" title="Générer Bulletin PDF">
                                    <i class="fas fa-file-pdf"></i>
                                </a>

                                {{-- Supprimer --}}
                                <form action="{{ route('agents.destroy', $agent->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cet agent ?')"
                                        title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>

                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="18" class="text-center text-muted">
                                Aucun agent enregistré
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $agents->links() }}
            </div>

        </div>
    </div>

@stop
