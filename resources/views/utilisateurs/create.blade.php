<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un utilisateur</title>
</head>
<body>
    <main>
        <h1>Ajouter un utilisateur</h1>

        @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ route('utilisateurs.store') }}" method="POST">
            @csrf
            <div>
                <label for="name">Nom</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required>
            </div>
            <div>
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required>
            </div>
            <div>
                <label for="city">Ville</label>
                <input id="city" name="city" type="text" value="{{ old('city') }}" required>
            </div>
            <div>
                <label for="phone">Téléphone</label>
                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required>
            </div>
            <div>
                <label for="company">Entreprise</label>
                <input id="company" name="company" type="text" value="{{ old('company') }}" required>
            </div>
            <button type="submit">Enregistrer</button>
        </form>

        <p><a href="{{ route('utilisateurs.index') }}">Retour à la liste</a></p>
    </main>
</body>
</html>
