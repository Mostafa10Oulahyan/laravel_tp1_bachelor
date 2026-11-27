<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche de {{ $utilisateur->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <main class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
        <a href="{{ route('utilisateurs.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">← Retour à la liste</a>

        <article class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="bg-gradient-to-r from-indigo-700 to-violet-600 px-6 py-8 text-white sm:px-8">
                <p class="text-sm font-semibold uppercase tracking-wider text-indigo-100">Fiche utilisateur</p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight">{{ $utilisateur->name }}</h1>
                <p class="mt-2 text-sm text-indigo-100">{{ $utilisateur->company }}</p>
            </div>
            <div class="grid gap-6 p-6 sm:grid-cols-2 sm:p-8">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Email</p>
                    <p class="mt-2 break-all text-sm font-medium text-slate-900">{{ $utilisateur->email }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Téléphone</p>
                    <p class="mt-2 text-sm font-medium text-slate-900">{{ $utilisateur->phone }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Ville</p>
                    <p class="mt-2 text-sm font-medium text-slate-900">{{ $utilisateur->city }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Entreprise</p>
                    <p class="mt-2 text-sm font-medium text-slate-900">{{ $utilisateur->company }}</p>
                </div>
            </div>
            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50 px-6 py-4 sm:flex-row sm:justify-end sm:px-8">
                <a href="{{ route('utilisateurs.index') }}" class="inline-flex justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">Retour à la liste</a>
                <a href="{{ route('utilisateurs.edit', $utilisateur->id) }}" class="inline-flex justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Modifier</a>
            </div>
        </article>
    </main>
</body>
</html>
