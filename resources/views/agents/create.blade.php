@extends('adminlte::page')

@section('title', 'Création Agent')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h4 class="mb-0">
            <i class="fas fa-user-plus text-primary mr-2"></i>
            Création d’un Agent
        </h4>

        <a href="{{ route('agents.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left mr-1"></i>
            Retour
        </a>
    </div>
@stop

@section('content')

    <div class="card card-primary shadow">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-id-card mr-1"></i>
                Informations de l’agent
            </h3>
        </div>

        <form method="POST" action="{{ route('agents.store') }}">
            @csrf

            <div class="card-body">

                {{-- Erreurs --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Erreur !</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="row">

                    {{-- Nom --}}
                    <div class="col-md-4">
                        <label>Nom</label>
                        <input type="text" name="nom" class="form-control" required>
                    </div>

                    {{-- Prénom --}}
                    <div class="col-md-4">
                        <label>Prénom</label>
                        <input type="text" name="prenom" class="form-control" required>
                    </div>

                </div>

                <br>

                <div class="row">

                    {{-- Direction --}}
                    <div class="col-md-4">
                        <label>Direction</label>
                        <select id="direction_id" class="form-control">
                            <option value="">-- Sélectionner Direction --</option>

                            @foreach ($directions as $direction)
                                <option value="{{ $direction->id }}">
                                    {{ $direction->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Service --}}
                    <div class="col-md-4">
                        <label>Service</label>
                        <select name="service_id" id="service_id" class="form-control" required>
                            <option value="">-- Sélectionner Service --</option>
                        </select>
                    </div>

                </div>

            </div>

            <div class="card-footer text-right">

                <button type="reset" class="btn btn-warning">
                    Réinitialiser
                </button>

                <button type="submit" class="btn btn-primary">
                    Enregistrer
                </button>

            </div>

        </form>

    </div>

@stop

@section('js')
    <script>
        document.getElementById('direction_id').addEventListener('change', function() {

            let directionId = this.value;
            let serviceSelect = document.getElementById('service_id');

            serviceSelect.innerHTML = '<option value="">Chargement...</option>';

            if (directionId === '') {
                serviceSelect.innerHTML = '<option value="">-- Sélectionner Service --</option>';
                return;
            }

            fetch('/services-by-direction/' + directionId)
                .then(response => response.json())
                .then(data => {

                    serviceSelect.innerHTML = '<option value="">-- Sélectionner Service --</option>';

                    data.forEach(function(service) {
                        serviceSelect.innerHTML +=
                            `<option value="${service.id}">${service.nom}</option>`;
                    });

                });
        });
    </script>
@stop
