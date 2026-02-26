@csrf

<div class="row">

    <div class="col-md-4">
        <label>Photo</label>
        <input type="file" name="photo" class="form-control">
    </div>

    <div class="col-md-4">
        <label>Matricule</label>
        <input type="text" name="matricule" class="form-control" required>
    </div>

    <div class="col-md-4">
        <label>Date de Naissance</label>
        <input type="date" name="date_naissance" class="form-control">
    </div>

</div>

<div class="row">

    <div class="col-md-4">
        <label>Nom</label>
        <input type="text" name="nom" class="form-control" required>
    </div>

    <div class="col-md-4">
        <label>Prénoms</label>
        <input type="text" name="prenoms" class="form-control" required>
    </div>

    <div class="col-md-4">
        <label>Sexe</label>
        <select name="sexe" class="form-control">
            <option value="">-- Sélectionner --</option>
            <option value="Masculin">Masculin</option>
            <option value="Féminin">Féminin</option>
        </select>
    </div>

</div>

<div class="row">

    <div class="col-md-4">
        <label>Téléphone</label>
        <input type="text" name="telephone" class="form-control">
    </div>

    <div class="col-md-4">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
    </div>

    <div class="col-md-4">
        <label>Adresse</label>
        <input type="text" name="adresse" class="form-control">
    </div>

</div>

<div class="row">

    <div class="col-md-4">
        <label>Poste</label>
        <input type="text" name="poste" class="form-control">
    </div>

    <div class="col-md-4">
        <label>Catégorie</label>
        <input type="number" name="categorie" class="form-control" required>
    </div>

    <div class="col-md-4">
        <label>Grade</label>
        <input type="text" name="grade" class="form-control">
    </div>

</div>

<div class="row">

    <div class="col-md-4">
        <label>Echelon</label>
        <input type="number" name="echelon" class="form-control" required>
    </div>

    <div class="col-md-4">
        <label>Indice</label>
        <input type="number" name="indice" class="form-control">
    </div>

    <div class="col-md-4">
        <label>Salaire de base</label>
        <input type="number" name="salaire_base" class="form-control" value="0" required>
    </div>

</div>

<div class="row">

    <div class="col-md-4">
        <label>Mode de paiement</label>
        <select name="mode_paiement" class="form-control">
            <option value="">-- Sélectionner --</option>
            <option value="Virement">Virement</option>
            <option value="Espèces">Espèces</option>
            <option value="Chèque">Chèque</option>
        </select>
    </div>

    <div class="col-md-4">
        <label>Direction</label>
        <select id="direction" class="form-control">
            <option value="">-- Sélectionner Direction --</option>
            @foreach ($directions as $direction)
                <option value="{{ $direction->id }}">
                    {{ $direction->nom }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label>Service</label>
        <select name="service_id" id="service" class="form-control" required>
            <option value="">-- Sélectionner Service --</option>
        </select>
    </div>

</div>
