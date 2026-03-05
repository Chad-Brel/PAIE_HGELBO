@extends('adminlte::page')

@section('title', 'Créer un agent')

@section('content_header')
    <div class="d-flex justify-content-between">
        <h1 class="m-0 text-dark">
            <i class="fas fa-user-plus"></i> Nouvel Agent
        </h1>
    </div>
@stop


@section('content')

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h3 class="card-title">Informations de l'agent</h3>
        </div>

        <form action="{{ route('agents.store') }}" method="POST" enctype="multipart/form-data">

            @csrf

            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif


                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label>Nom</label>
                        <input type="text" name="nom" class="form-control" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Prénoms</label>
                        <input type="text" name="prenoms" class="form-control" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Matricule</label>
                        <input type="text" name="matricule" class="form-control" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label>Sexe</label>
                        <select name="sexe" class="form-control">
                            <option value="">Choisir</option>
                            <option value="M">Masculin</option>
                            <option value="F">Féminin</option>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label>Diplôme</label>
                        <select name="diplome_id" class="form-control">
                            <option value="">Choisir</option>

                            @foreach ($diplomes as $diplome)
                                <option value="{{ $diplome->id }}">
                                    {{ $diplome->nom }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label>Statut</label>
                        <select name="statut_id" class="form-control">
                            <option value="">Choisir</option>

                            @foreach ($statuts as $statut)
                                <option value="{{ $statut->id }}">
                                    {{ $statut->nom }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                </div>


                {{-- NOUVEAU BLOC --}}
                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label>Direction</label>

                        <select name="direction_id" id="direction" class="form-control">
                            <option value="">Choisir</option>

                            @foreach ($directions as $direction)
                                <option value="{{ $direction->id }}">
                                    {{ $direction->nom }}
                                </option>
                            @endforeach

                        </select>
                    </div>


                    <div class="col-md-4 mb-3">
                        <label>Service</label>

                        <select name="service_id" id="service" class="form-control">
                            <option value="">Choisir</option>

                            @foreach ($services as $service)
                                <option value="{{ $service->id }}">
                                    {{ $service->nom }}
                                </option>
                            @endforeach

                        </select>
                    </div>


                    <div class="col-md-4 mb-3">
                        <label>Grade</label>

                        <select name="grade_id" class="form-control">
                            <option value="">Choisir</option>

                            @foreach ($grades as $grade)
                                <option value="{{ $grade->id }}">
                                    {{ $grade->nom }}
                                </option>
                            @endforeach

                        </select>
                    </div>


                    <div class="col-md-4 mb-3">
                        <label>Spécialité</label>

                        <select name="specialite_id" class="form-control">
                            <option value="">Choisir</option>

                            @foreach ($specialites as $specialite)
                                <option value="{{ $specialite->id }}">
                                    {{ $specialite->nom }}
                                </option>
                            @endforeach

                        </select>
                    </div>


                    <div class="col-md-4 mb-3">
                        <label>Téléphone</label>
                        <input type="text" name="telephone" class="form-control">
                    </div>


                    <div class="col-md-4 mb-3">
                        <label>Photo</label>
                        <input type="file" name="photo" class="form-control">
                    </div>

                </div>


                <hr>

                <h4 class="text-primary">
                    <i class="fas fa-money-bill-wave"></i>
                    Grille salariale
                </h4>

                <div class="row">

                    <div class="col-md-3 mb-3">
                        <label>Catégorie</label>

                        <select name="categorie" id="categorie" class="form-control">
                            <option value="">Choisir</option>

                            @foreach ($grilles->unique('categorie') as $grille)
                                <option value="{{ $grille->categorie }}">
                                    {{ $grille->categorie }}
                                </option>
                            @endforeach

                        </select>
                    </div>


                    <div class="col-md-3 mb-3">
                        <label>Échelon</label>

                        <select name="echelon" id="echelon" class="form-control">
                            <option value="">Choisir</option>
                        </select>

                    </div>


                    <div class="col-md-3 mb-3">
                        <label>Indice</label>
                        <input type="text" id="indice" name="indice" class="form-control" readonly>
                    </div>


                    <div class="col-md-3 mb-3">
                        <label>Salaire de base</label>
                        <input type="text" id="salaire" name="salaire_base" class="form-control" readonly>
                    </div>

                </div>

            </div>


            <div class="card-footer">

                <button class="btn btn-success">
                    <i class="fas fa-save"></i>
                    Enregistrer
                </button>

                <a href="{{ route('agents.index') }}" class="btn btn-secondary">
                    Retour
                </a>

            </div>

        </form>

    </div>

@stop


@section('js')

    <script>
        let grilles = @json($grilles);


        /* ECHELON SELON CATEGORIE */

        document.getElementById('categorie').addEventListener('change', function() {

            let categorie = this.value;

            let echelons = grilles
                .filter(g => g.categorie == categorie)
                .map(g => g.echelon);

            let unique = [...new Set(echelons)];

            let select = document.getElementById('echelon');

            select.innerHTML = '<option value="">Choisir</option>';

            unique.forEach(function(e) {

                select.innerHTML += `<option value="${e}">${e}</option>`;

            });

        });


        /* SALAIRE SELON ECHELON */

        document.getElementById('echelon').addEventListener('change', function() {

            let categorie = document.getElementById('categorie').value;

            let echelon = this.value;

            let grille = grilles.find(g =>
                g.categorie == categorie &&
                g.echelon == echelon
            );

            if (grille) {

                document.getElementById('indice').value = grille.indice;

                document.getElementById('salaire').value =
                    Number(grille.salaire).toLocaleString('fr-FR');

            }

        });


        /* SERVICES SELON DIRECTION */

        document.getElementById('direction').addEventListener('change', function() {

            let direction_id = this.value;

            fetch('/services/direction/' + direction_id)

                .then(response => response.json())

                .then(data => {

                    let select = document.getElementById('service');

                    select.innerHTML = '<option value="">Choisir</option>';

                    data.forEach(function(service) {

                        select.innerHTML += `<option value="${service.id}">${service.nom}</option>`;

                    });

                });

        });
    </script>

@stop
