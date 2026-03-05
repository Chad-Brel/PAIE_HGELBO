<div class="row">

    <div class="col-md-4 mb-3">
        <label>Matricule</label>
        <input type="text" name="matricule" value="{{ old('matricule', $agent->matricule ?? '') }}" class="form-control">
    </div>

    <div class="col-md-4 mb-3">
        <label>Nom</label>
        <input type="text" name="nom" value="{{ old('nom', $agent->nom ?? '') }}" class="form-control">
    </div>

    <div class="col-md-4 mb-3">
        <label>Prénoms</label>
        <input type="text" name="prenoms" value="{{ old('prenoms', $agent->prenoms ?? '') }}" class="form-control">
    </div>

    <div class="col-md-4 mb-3">
        <label>Salaire Base</label>
        <input type="number" name="salaire_base" value="{{ old('salaire_base', $agent->salaire_base ?? '') }}"
            class="form-control">
    </div>

</div>
