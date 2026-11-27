<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des utilisateurs</title>
</head>
<body>
    <main>
        <h1>Liste des utilisateurs</h1>

        @if (session('success'))
            <p role="status">{{ session('success') }}</p>
        @endif

        <p><a href="{{ route('utilisateurs.create') }}">Ajouter un utilisateur</a></p>

        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Ville</th>
                    <th>Téléphone</th>
                    <th>Entreprise</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($utilisateurs as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->city }}</td>
                        <td>{{ $user->phone }}</td>
                        <td>{{ $user->company }}</td>
                        <td>
                            <a href="{{ route('utilisateurs.show', $user->id) }}">Détail</a>
                            <a href="{{ route('utilisateurs.edit', $user->id) }}">Modifier</a>
                            <form action="{{ route('utilisateurs.destroy', $user->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Aucun utilisateur enregistré.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </main>
</body>
</html>
