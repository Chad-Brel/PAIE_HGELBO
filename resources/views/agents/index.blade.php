@extends('adminlte::page')

@section('title', 'Gestion des Agents')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h3 class="text-primary font-weight-bold">
            <i class="fas fa-users"></i> Gestion des Agents
        </h3>

        <a href="{{ route('agents.create') }}" class="btn btn-success shadow-sm">
            <i class="fas fa-user-plus"></i> Ajouter
        </a>
    </div>
@stop


@section('content')

    {{-- MESSAGE SUCCESS --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    <div class="card shadow border-0">
        <div class="card-body table-responsive p-0">

            <table class="table table-hover table-bordered text-center align-middle mb-0">

                <thead class="bg-primary text-white">
                    <tr>
                        <th>Photo</th>
                        <th>Matricule</th>
                        <th>Nom Complet</th>
                        <th>Téléphone</th>
                        <th>Service</th>
                        <th>Grade</th>
                        <th>Salaire Base</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($agents as $agent)
                        <tr>

                            {{-- PHOTO --}}
                            <td>
                                <img src="{{ $agent->photo ? asset('images/' . $agent->photo) : asset('images/photopardefautpouragent.png') }}"
                                    width="45" height="45" class="rounded-circle shadow-sm"
                                    style="object-fit:cover;">
                            </td>

                            {{-- MATRICULE --}}
                            <td>
                                <span class="badge badge-dark">
                                    {{ $agent->matricule }}
                                </span>
                            </td>

                            {{-- NOM COMPLET --}}
                            <td class="font-weight-bold text-primary">
                                {{ $agent->nom_complet }}
                            </td>

                            {{-- TELEPHONE --}}
                            <td>
                                {{ $agent->telephone ?? '-' }}
                            </td>

                            {{-- SERVICE --}}
                            <td>
                                {{ $agent->service->nom ?? '-' }}
                            </td>

                            {{-- GRADE --}}
                            <td>
                                {{ $agent->grade->nom ?? '-' }}
                            </td>

                            {{-- SALAIRE --}}
                            <td class="text-success font-weight-bold">
                                {{ number_format($agent->salaire_base, 0, ',', ' ') }} FCFA
                            </td>

                            {{-- ACTIONS --}}
                            <td>
                                <a href="{{ route('agents.show', $agent->id) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('agents.edit', $agent->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('agents.destroy', $agent->id) }}" method="POST"
                                    style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Supprimer cet agent ?')"
                                        class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="text-muted py-4">
                                <i class="fas fa-folder-open fa-2x mb-2"></i><br>
                                Aucun agent enregistré
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="card-footer bg-white">
            {{ $agents->links() }}
        </div>
    </div>

@stop
