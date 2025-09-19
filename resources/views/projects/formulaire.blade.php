<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivi des Projets</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>SAISIE DES PROJETS</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('projets.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="codeProjet">Code projet</label>
                <input type="text" id="codeProjet" name="codeProjet" required>
            </div>

            <div class="form-group">
                <label for="nomProjet">Nom du projet</label>
                <input type="text" id="nomProjet" name="nomProjet" required>
            </div>

            <div class="form-group">
                <label for="dateLancement">Date de lancement</label>
                <input type="date" id="dateLancement" name="dateLancement" required>
            </div>

            <div class="form-group">
                <label for="duree">Durée (jours)</label>
                <input type="number" id="duree" name="duree" min="1" required>
            </div>

            <div class="form-group">
                <label for="codLocalite">Localité</label>
                <select id="codLocalite" name="codLocalite" required>
                    <option value="">Sélectionnez une localité</option>
                    @foreach($localites as $localite)
                        <option value="{{ $localite->codLocalite }}">{{ $localite->nomLocalite }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <button type="submit">Soumettre</button>
                <button type="reset">Annuler</button>
            </div>
        </form>

    </div>
</body>
</html>