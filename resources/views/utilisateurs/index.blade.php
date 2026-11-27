<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des utilisateurs</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <header class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">Gestion</p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Utilisateurs</h1>
                <p class="mt-2 text-sm text-slate-600">Consultez et gérez les utilisateurs enregistrés.</p>
            </div>
            <a href="{{ route('utilisateurs.create') }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                Ajouter un utilisateur
            </a>
        </header>

        @if (session('success'))
            <p role="status" class="mt-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </p>
        @endif

        <div class="mt-8 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="px-6 py-4">Nom</th>
                            <th scope="col" class="px-6 py-4">Email</th>
                            <th scope="col" class="px-6 py-4">Ville</th>
                            <th scope="col" class="px-6 py-4">Téléphone</th>
                            <th scope="col" class="px-6 py-4">Entreprise</th>
                            <th scope="col" class="px-6 py-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($utilisateurs as $user)
                            <tr class="transition hover:bg-slate-50">
                                <td class="whitespace-nowrap px-6 py-4 font-medium text-slate-900">{{ $user->name }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-slate-600">{{ $user->email }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-slate-600">{{ $user->city }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-slate-600">{{ $user->phone }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-slate-600">{{ $user->company }}</td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('utilisateurs.show', $user->id) }}" class="font-medium text-indigo-600 hover:text-indigo-800 focus-visible:rounded focus-visible:outline-2 focus-visible:outline-indigo-600">Détail</a>
                                        <a href="{{ route('utilisateurs.edit', $user->id) }}" class="font-medium text-slate-600 hover:text-slate-900 focus-visible:rounded focus-visible:outline-2 focus-visible:outline-indigo-600">Modifier</a>
                                        <form action="{{ route('utilisateurs.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Supprimer cet utilisateur ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-medium text-rose-600 hover:text-rose-800 focus-visible:rounded focus-visible:outline-2 focus-visible:outline-rose-600">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                    <tr>
                                <td colspan="6" class="px-6 py-14 text-center">
                                    <p class="font-semibold text-slate-900">Aucun utilisateur</p>
                                    <p class="mt-1 text-sm text-slate-500">Ajoutez un utilisateur pour le voir apparaître ici.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
