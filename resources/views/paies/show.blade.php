@extends('adminlte::page')

@section('title', 'Bulletin de paie')

@section('content_header')
    <h1>Bulletin de Paie</h1>
@stop

@section('content')

    <div class="card">
        <div class="card-body">

            <h4>
                Agent : {{ $paie->agent->nom }} {{ $paie->agent->prenom ?? '' }}
            </h4>

            <p>
                Mois : {{ $paie->mois }} / {{ $paie->annee }}
            </p>

            <hr>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Libellé</th>
                        <th>Type</th>
                        <th>Montant</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($paie->details as $detail)
                        <tr>
                            <td>{{ $detail->libelle }}</td>
                            <td>
                                @if ($detail->type == 'gain')
                                    <span class="text-success">Gain</span>
                                @else
                                    <span class="text-danger">Retenue</span>
                                @endif
                            </td>
                            <td>{{ number_format($detail->montant, 0, ',', ' ') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <hr>

            <h5>Total Gains : {{ number_format($paie->total_gains, 0, ',', ' ') }}</h5>
            <h5>Total Retenues : {{ number_format($paie->total_retenues, 0, ',', ' ') }}</h5>

            <h3 class="text-primary">
                Net à payer : {{ number_format($paie->net_arrondi, 0, ',', ' ') }}
            </h3>

        </div>
    </div>

@stop
