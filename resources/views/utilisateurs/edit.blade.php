<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier {{ $utilisateur->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <main class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
        <a href="{{ route('utilisateurs.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">← Retour à la liste</a>
        <header class="mt-6">
            <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">Modification</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Modifier {{ $utilisateur->name }}</h1>
            <p class="mt-2 text-sm text-slate-600">Mettez à jour les informations de cet utilisateur.</p>
        </header>

        @if ($errors->any())
            <ul role="alert" class="mt-6 space-y-1 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ route('utilisateurs.update', $utilisateur->id) }}" method="POST" class="mt-8 space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @csrf
            @method('PUT')
            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Nom</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $utilisateur->name) }}" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $utilisateur->email) }}" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10">
                </div>
                <div>
                    <label for="city" class="block text-sm font-medium text-slate-700">Ville</label>
                    <input id="city" name="city" type="text" value="{{ old('city', $utilisateur->city) }}" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-slate-700">Téléphone</label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone', $utilisateur->phone) }}" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10">
                </div>
                <div class="sm:col-span-2">
                    <label for="company" class="block text-sm font-medium text-slate-700">Entreprise</label>
                    <input id="company" name="company" type="text" value="{{ old('company', $utilisateur->company) }}" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10">
                </div>
            </div>
            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
                <a href="{{ route('utilisateurs.index') }}" class="inline-flex justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">Annuler</a>
                <button type="submit" class="inline-flex justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Enregistrer les modifications</button>
            </div>
        </form>
    </main>
</body>
</html>
