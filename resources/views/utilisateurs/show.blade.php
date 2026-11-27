<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche de {{ $utilisateur->name }}</title>
</head>
<body>
    <main>
        <article>
            <h1>{{ $utilisateur->name }}</h1>
            <p><strong>Email :</strong> {{ $utilisateur->email }}</p>
            <p><strong>Ville :</strong> {{ $utilisateur->city }}</p>
            <p><strong>Téléphone :</strong> {{ $utilisateur->phone }}</p>
            <p><strong>Entreprise :</strong> {{ $utilisateur->company }}</p>
        </article>

        <p><a href="{{ route('utilisateurs.edit', $utilisateur->id) }}">Modifier</a></p>
        <p><a href="{{ route('utilisateurs.index') }}">Retour à la liste</a></p>
    </main>
</body>
</html>
