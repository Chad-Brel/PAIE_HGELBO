@extends('adminlte::page')

@section('title', 'Gestion des Conférences')

@section('content_header')
    <h1 class="text-center font-weight-bold">
        Gestion des Conférences
    </h1>
@stop

@section('content')

    <div class="card">
        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped table-sm">
                <thead class="bg-dark text-white text-center">
                    <tr>
                        <th>Nom & Prénoms</th>
                        <th>Sexe</th>
                        <th>Salaire Base</th>
                        <th>Sujétion</th>
                        <th>Risque</th>
                        <th>Hinterland</th>
                        <th>Rayon X</th>
                        <th>Caisse</th>
                        <th>Garde</th>
                        <th>Ind. Part.</th>
                        <th>Ind. Fonction</th>
                        <th>Ind. Logement</th>
                        <th>Ind. Log. Form</th>
                        <th>TOL</th>
                        <th>Transport</th>
                        <th>Net à Payer</th>
                        <th>CNSS Patronale</th>
                        <th>Somme Ord.</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($agents as $agent)
                        @php
                            $rem = $agent->remunerations->last();

                            $net = $rem->net_a_payer ?? 0;
                            $cnss = $rem->cnss_patronale ?? 0;
                            $ord = $rem->somme_ordonnancer ?? 0;
                        @endphp

                        <tr>
                            <td>
                                <strong>{{ $agent->nom }} {{ $agent->prenoms }}</strong>
                                <br>
                                <small>
                                    Cat: {{ $agent->categorie->nom ?? '-' }} |
                                    Ech: {{ $agent->echelon->nom ?? '-' }} |
                                    Statut: {{ $agent->statut->nom ?? '-' }}
                                </small>
                            </td>

                            <td>{{ $agent->sexe }}</td>

                            <td>{{ number_format($agent->salaire_base ?? 0, 0, ',', ' ') }}</td>
                            <td>{{ number_format($rem->prime_sugetion ?? 0, 0, ',', ' ') }}</td>
                            <td>{{ number_format($rem->prime_risque ?? 0, 0, ',', ' ') }}</td>
                            <td>{{ number_format($rem->prime_hinterland ?? 0, 0, ',', ' ') }}</td>
                            <td>{{ number_format($rem->prime_rayon_x ?? 0, 0, ',', ' ') }}</td>
                            <td>{{ number_format($rem->prime_caisse ?? 0, 0, ',', ' ') }}</td>
                            <td>{{ number_format($rem->prime_garde ?? 0, 0, ',', ' ') }}</td>
                            <td>{{ number_format($rem->indemnite_particuliere ?? 0, 0, ',', ' ') }}</td>
                            <td>{{ number_format($rem->indemnite_fonction ?? 0, 0, ',', ' ') }}</td>
                            <td>{{ number_format($rem->indemnite_logement ?? 0, 0, ',', ' ') }}</td>
                            <td>{{ number_format($rem->indemnite_logement_formation ?? 0, 0, ',', ' ') }}</td>
                            <td>{{ number_format($rem->tol ?? 0, 0, ',', ' ') }}</td>
                            <td>{{ number_format($rem->indemnite_transport ?? 0, 0, ',', ' ') }}</td>

                            <td class="text-success font-weight-bold">
                                {{ number_format($net, 0, ',', ' ') }}
                            </td>

                            <td class="text-warning">
                                {{ number_format($cnss, 0, ',', ' ') }}
                            </td>

                            <td class="text-danger font-weight-bold">
                                {{ number_format($ord, 0, ',', ' ') }}
                            </td>

                            <td>
                                <a href="{{ route('agents.edit', $agent->id) }}" class="btn btn-sm btn-primary">
                                    Modifier
                                </a>

                                <form action="{{ route('agents.destroy', $agent->id) }}" method="POST"
                                    style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" onclick="return confirm('Supprimer cet agent ?')"
                                        class="btn btn-sm btn-danger">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="19" class="text-center">
                                Aucun agent trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

@stop
