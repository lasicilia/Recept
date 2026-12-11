@extends('layouts.base')

@section('content')
<main class="min-h-screen bg-slate-50 dark:bg-slate-950 px-4 py-10 text-slate-900 dark:text-slate-100 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl">
        <header class="mb-8 overflow-hidden rounded-3xl bg-gradient-to-br from-violet-700 via-violet-700 to-indigo-800 p-6 text-white shadow-xl shadow-violet-950/10 sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/15 pb-5">
                <a href="{{ route('home') }}" class="text-xl font-extrabold tracking-wide">
                    RECEPT<span class="text-violet-200">.</span>
                    <span class="ml-2 text-xs font-medium text-violet-100">Espace responsable</span>
                </a>
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        id="theme-toggle"
                        class="rounded-xl border border-white/20 bg-white/10 p-3 text-white transition hover:bg-white/20"
                        aria-label="Passer en mode sombre"
                        title="Changer le thème">
                        <span class="material-icons-outlined dark:hidden">dark_mode</span>
                        <span class="material-icons-outlined hidden dark:inline">light_mode</span>
                    </button>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-xl border border-white/20 px-4 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                            <span class="material-icons-outlined text-lg">logout</span>
                            Déconnexion
                        </button>
                    </form>
                </div>
            </div>
            <div class="mt-6 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wide text-violet-200">Votre espace de gestion</p>
                    <h1 class="mt-2 text-3xl font-bold sm:text-4xl">Bonjour, {{ $user->name }}</h1>
                    <p class="mt-2 max-w-2xl text-violet-100">
                        Gérez vos salles et les réservations qui leur sont associées.
                    </p>
                </div>
                <a href="{{ route('salle.create') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 font-semibold text-violet-800 transition hover:bg-violet-50">
                    <span class="material-icons-outlined">add</span>
                    Ajouter une salle
                </a>
            </div>
        </header>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-800 dark:border-green-900 dark:bg-green-950/40 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-800 dark:border-red-900 dark:bg-red-950/40 dark:text-red-300">
                {{ session('error') }}
            </div>
        @endif

        <section class="mb-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Statistiques">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <p class="text-sm text-slate-500 dark:text-slate-400">Mes salles</p>
                <p class="mt-2 text-3xl font-bold">{{ $totalSalles }}</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <p class="text-sm text-slate-500 dark:text-slate-400">Réservations reçues</p>
                <p class="mt-2 text-3xl font-bold">{{ $totalReservations }}</p>
            </article>
            <article class="rounded-2xl border border-amber-200 bg-amber-50 p-5 shadow-sm dark:border-amber-900 dark:bg-amber-950/30">
                <p class="text-sm text-amber-800 dark:text-amber-300">En attente</p>
                <p class="mt-2 text-3xl font-bold text-amber-900 dark:text-amber-200">{{ $reservationsEnAttente }}</p>
            </article>
            <article class="rounded-2xl border border-green-200 bg-green-50 p-5 shadow-sm dark:border-green-900 dark:bg-green-950/30">
                <p class="text-sm text-green-800 dark:text-green-300">Confirmées</p>
                <p class="mt-2 text-3xl font-bold text-green-900 dark:text-green-200">{{ $reservationsConfirmees }}</p>
            </article>
        </section>

        <section class="mb-10 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-4 border-b border-slate-200 p-5 dark:border-slate-800 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-bold">Mes salles</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Seules les salles qui vous sont affectées apparaissent ici.
                    </p>
                </div>
                <form action="{{ route('responsable.dashboard') }}" method="GET" class="flex flex-wrap gap-2">
                    <label class="sr-only" for="categorie_id">Filtrer par catégorie</label>
                    <select id="categorie_id" name="categorie_id"
                            class="min-w-52 rounded-xl border-slate-300 bg-white text-sm dark:border-slate-700 dark:bg-slate-800">
                        <option value="">Toutes mes catégories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(($filters['categorie_id'] ?? '') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    <button class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white dark:bg-slate-700" type="submit">
                        Filtrer
                    </button>
                    @if (!empty($filters['categorie_id']))
                        <a href="{{ route('responsable.dashboard') }}"
                           class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold dark:border-slate-700">
                            Réinitialiser
                        </a>
                    @endif
                </form>
            </div>

            <div class="grid gap-5 p-5 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($salles as $salle)
                    <article class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800">
                        <img src="{{ $salle->image_urls[0] ?? 'https://via.placeholder.com/640x360' }}"
                             alt="{{ $salle->name }}"
                             class="h-48 w-full object-cover">
                        <div class="p-5">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-lg font-bold">{{ $salle->name }}</h3>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                        {{ $salle->categorie->name ?? 'Catégorie non renseignée' }}
                                        · {{ $salle->city ?? 'Ville non renseignée' }}
                                    </p>
                                </div>
                                <span class="rounded-full bg-primary/10 px-3 py-1 text-xs font-bold uppercase text-primary">
                                    {{ strtoupper($salle->gamme ?? 'standard') }}
                                </span>
                            </div>
                            <dl class="mt-4 grid grid-cols-2 gap-3 text-sm">
                                <div>
                                    <dt class="text-slate-500 dark:text-slate-400">Capacité</dt>
                                    <dd class="mt-1 font-semibold">{{ $salle->capacity }} personnes</dd>
                                </div>
                                <div>
                                    <dt class="text-slate-500 dark:text-slate-400">Prix</dt>
                                    <dd class="mt-1 font-semibold">{{ number_format((float) $salle->price, 0, ',', ' ') }} FCFA</dd>
                                </div>
                                <div>
                                    <dt class="text-slate-500 dark:text-slate-400">Échéancier</dt>
                                    <dd class="mt-1 font-semibold">{{ $salle->installment_count ?? 1 }} tranche(s)</dd>
                                </div>
                                <div>
                                    <dt class="text-slate-500 dark:text-slate-400">Publication</dt>
                                    <dd class="mt-1 font-semibold">
                                        @if ($salle->status === 'approved')
                                            Publiée
                                        @elseif ($salle->status === 'pending')
                                            En validation
                                        @else
                                            Refusée
                                        @endif
                                    </dd>
                                </div>
                            </dl>
                            <div class="mt-5 flex flex-wrap gap-2">
                                <a href="{{ route('salle.show', $salle->id) }}"
                                   class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold dark:border-slate-700">
                                    Voir
                                </a>
                                <a href="{{ route('salle.edit', $salle->id) }}"
                                   class="rounded-lg bg-primary px-3 py-2 text-sm font-semibold text-white">
                                    Modifier
                                </a>
                                <form action="{{ route('salle.destroy', $salle->id) }}" method="POST"
                                      onsubmit="return confirm('Supprimer cette salle ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="rounded-lg border border-red-200 px-3 py-2 text-sm font-semibold text-red-600 dark:border-red-900 dark:text-red-400">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-xl bg-slate-50 p-8 text-center dark:bg-slate-800/50">
                        <h3 class="font-semibold">Aucune salle dans cette catégorie</h3>
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                            Ajoutez une salle ou choisissez une autre catégorie.
                        </p>
                    </div>
                @endforelse
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="border-b border-slate-200 p-5 dark:border-slate-800">
                <h2 class="text-xl font-bold">Réservations de mes salles</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Les demandes sont associées à la salle concernée et à son client.
                </p>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($reservations as $reservation)
                    <article class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="font-bold">{{ $reservation->salle->name ?? 'Salle supprimée' }}</h3>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                {{ $reservation->salle->categorie->name ?? 'Catégorie non renseignée' }}
                                · Client : {{ $reservation->client->name ?? 'Non renseigné' }}
                            </p>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Du {{ $reservation->start_date ? \Illuminate\Support\Carbon::parse($reservation->start_date)->format('d/m/Y') : '—' }}
                                au {{ $reservation->end_date ? \Illuminate\Support\Carbon::parse($reservation->end_date)->format('d/m/Y') : '—' }}
                                · {{ $reservation->start_time ?? '--:--' }} – {{ $reservation->end_time ?? '--:--' }}
                            </p>
                        </div>
                        <div class="flex items-center gap-3">
                            @if ($reservation->status === 'pending')
                                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800 dark:bg-amber-900/30 dark:text-amber-300">En attente</span>
                            @elseif ($reservation->status === 'success')
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-800 dark:bg-green-900/30 dark:text-green-300">Confirmée</span>
                            @elseif ($reservation->status === 'failed')
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-800 dark:bg-red-900/30 dark:text-red-300">Refusée</span>
                            @else
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700 dark:bg-slate-800 dark:text-slate-300">{{ ucfirst($reservation->status) }}</span>
                            @endif
                            <a href="{{ route('reservation.show', $reservation->id) }}"
                               class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold dark:border-slate-700">
                                Détails
                            </a>
                        </div>
                    </article>
                @empty
                    <p class="p-8 text-center text-sm text-slate-500 dark:text-slate-400">
                        Aucune réservation pour vos salles pour le moment.
                    </p>
                @endforelse
            </div>
        </section>
    </div>
</main>
@endsection
