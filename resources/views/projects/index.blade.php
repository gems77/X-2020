<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Projets</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>Liste des projets</h1>
        
        <a href="{{ route('projets.form') }}">
            <button>Ajouter un nouveau projet</button>
        </a>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Nom</th>
                    <th>Date de lancement</th>
                    <th>Durée (jours)</th>
                    <th>Localité</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($projets as $projet)
                    <tr>
                        <td>{{ $projet->codeProjet }}</td>
                        <td>{{ $projet->nomProjet }}</td>
                        <td>{{ $projet->dateLancement }}</td>
                        <td>{{ $projet->duree }}</td>
                        <td>{{ $projet->localite->nomLocalite }}</td>
                        <td class="actions">
                            <a href="{{ route('projets.edit', $projet->codeProjet) }}">
                                <button>Modifier</button>
                            </a>
                            <form action="{{ route('projets.destroy', $projet->codeProjet) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Êtes-vous sûr?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>