<!DOCTYPE html>
<html>

<head>
    <title>Créer Agent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2>Créer un Agent</h2>

        <form action="{{ route('agents.store') }}" method="POST">
            @csrf
            <input type="text" name="matricule" placeholder="Matricule" class="form-control mb-2">
            <input type="text" name="nom" placeholder="Nom" class="form-control mb-2">
            <input type="text" name="prenom" placeholder="Prénom" class="form-control mb-2">
            <button class="btn btn-success">Enregistrer</button>
        </form>
    </div>
</body>

</html>
