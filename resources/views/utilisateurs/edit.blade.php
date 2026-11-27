<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier {{ $utilisateur->name }}</title>
</head>
<body>
    <main>
        <h1>Modifier {{ $utilisateur->name }}</h1>

        @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ route('utilisateurs.update', $utilisateur->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div>
                <label for="name">Nom</label>
                <input id="name" name="name" type="text" value="{{ old('name', $utilisateur->name) }}" required>
            </div>
            <div>
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $utilisateur->email) }}" required>
            </div>
            <div>
                <label for="city">Ville</label>
                <input id="city" name="city" type="text" value="{{ old('city', $utilisateur->city) }}" required>
            </div>
            <div>
                <label for="phone">Téléphone</label>
                <input id="phone" name="phone" type="tel" value="{{ old('phone', $utilisateur->phone) }}" required>
            </div>
            <div>
                <label for="company">Entreprise</label>
                <input id="company" name="company" type="text" value="{{ old('company', $utilisateur->company) }}" required>
            </div>
            <button type="submit">Enregistrer les modifications</button>
        </form>

        <p><a href="{{ route('utilisateurs.index') }}">Retour à la liste</a></p>
    </main>
</body>
</html>
