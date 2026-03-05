@extends('adminlte::page')

@section('title', 'Créer un bulletin')

@section('content_header')
    <h1>Créer un bulletin de paie</h1>
@stop

@section('content')

    <div class="card">
        <div class="card-body">

            <form action="{{ route('bulletins.store') }}" method="POST">
                @csrf

                <div class="row">

                    {{-- AGENT --}}
                    <div class="col-md-6 mb-3">
                        <label>Agent</label>
                        <select name="agent_id" id="agent_id" class="form-control" required>
                            <option value="">-- Choisir un agent --</option>
                            @foreach ($agents as $agent)
                                <option value="{{ $agent->id }}" data-indice="{{ $agent->indice }}">
                                    {{ $agent->nom }} {{ $agent->prenom ?? '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- MOIS --}}
                    <div class="col-md-3 mb-3">
                        <label>Mois</label>
                        <input type="number" name="mois" class="form-control" min="1" max="12" required>
                    </div>

                    {{-- ANNEE --}}
                    <div class="col-md-3 mb-3">
                        <label>Année</label>
                        <input type="number" name="annee" class="form-control" value="{{ date('Y') }}" required>
                    </div>

                    {{-- NOMBRE DE GARDES --}}
                    <div class="col-md-4 mb-3">
                        <label>Nombre de gardes</label>
                        <input type="number" name="nb_gardes" id="nb_gardes" class="form-control" value="0"
                            min="0">
                    </div>

                </div>

                <hr>

                {{-- SIMULATION --}}
                <h5>Simulation estimative</h5>

                <div class="alert alert-light">
                    <p>Salaire de base : <strong id="sim_base">0</strong></p>
                    <p>Prime de garde : <strong id="sim_garde">0</strong></p>
                    <hr>
                    <p>Total estimé : <strong id="sim_total">0</strong></p>
                </div>

                <button type="submit" class="btn btn-success">
                    Enregistrer le bulletin
                </button>

                <a href="{{ route('bulletins.index') }}" class="btn btn-secondary">
                    Retour
                </a>

            </form>

        </div>
    </div>

@stop

@section('js')
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const agentSelect = document.getElementById('agent_id');
            const nbGardesInput = document.getElementById('nb_gardes');

            const pointIndice = {{ \App\Models\Parametre::where('cle', 'point_indice')->value('valeur') ?? 0 }};
            const tarifGarde = {{ \App\Models\Parametre::where('cle', 'prime_garde')->value('valeur') ?? 0 }};

            let indiceAgent = 0;

            agentSelect.addEventListener('change', function() {
                let selected = this.options[this.selectedIndex];
                indiceAgent = selected.getAttribute('data-indice') ?? 0;
                updateSimulation();
            });

            nbGardesInput.addEventListener('input', updateSimulation);

            function updateSimulation() {

                let salaireBase = indiceAgent * pointIndice;
                let primeGarde = nbGardesInput.value * tarifGarde;
                let total = salaireBase + primeGarde;

                document.getElementById('sim_base').innerText = salaireBase.toLocaleString();
                document.getElementById('sim_garde').innerText = primeGarde.toLocaleString();
                document.getElementById('sim_total').innerText = total.toLocaleString();
            }

        });
    </script>
@stop
