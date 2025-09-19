<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un Projet</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>MODIFICATION DU PROJET</h1>

        <form action="{{ route('projets.update', $projet->codeProjet) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="codeProjet">Code projet</label>
                <input type="text" id="codeProjet" name="codeProjet" value="{{ $projet->codeProjet }}" disabled>
                <small>(Le code projet ne peut pas être modifié)</small>
            </div>

            <div class="form-group">
                <label for="nomProjet">Nom du projet</label>
                <input type="text" id="nomProjet" name="nomProjet" value="{{ $projet->nomProjet }}" required>
            </div>

            <div class="form-group">
                <label for="dateLancement">Date de lancement</label>
                <input type="date" id="dateLancement" name="dateLancement" value="{{ $projet->dateLancement }}" required>
            </div>

            <div class="form-group">
                <label for="duree">Durée (jours)</label>
                <input type="number" id="duree" name="duree" value="{{ $projet->duree }}" min="1" required>
            </div>

            <div class="form-group">
                <label for="codLocalite">Localité</label>
                <select id="codLocalite" name="codLocalite" required>
                    <option value="">Sélectionnez une localité</option>
                    @foreach($localites as $localite)
                        <option value="{{ $localite->codLocalite }}" {{ $projet->codLocalite == $localite->codLocalite ? 'selected' : '' }}>
                            {{ $localite->nomLocalite }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <button type="submit">Mettre à jour</button>
                <a href="{{ route('projets.index') }}">
                    <button type="button">Annuler</button>
                </a>
            </div>
        </form>
    </div>
</body>
</html>