@extends('layouts.base')

@section('content')
<main class="min-h-screen bg-slate-50 px-4 py-10 text-slate-900 dark:bg-slate-950 dark:text-slate-100 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl">
        <header class="mb-8 rounded-3xl bg-gradient-to-br from-violet-700 to-indigo-800 p-6 text-white shadow-xl sm:p-8">
            <div class="flex flex-wrap items-end justify-between gap-5">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wide text-violet-200">Administration RECEPT</p>
                    <h1 class="mt-2 text-3xl font-bold sm:text-4xl">Bonjour, {{ $user->name }}</h1>
                    <p class="mt-2 text-violet-100">Gérez les salles, les responsables et les demandes d’inscription.</p>
                </div>
                <a href="{{ route('salle.create') }}" class="rounded-xl bg-white px-5 py-3 font-semibold text-violet-800 hover:bg-violet-50">
                    + Ajouter une salle
                </a>
            </div>
        </header>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-green-700 dark:border-green-800 dark:bg-green-950/40 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        <section class="mb-8 grid gap-4 sm:grid-cols-2">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <p class="text-sm text-slate-500 dark:text-slate-400">Salles enregistrées</p>
                <p class="mt-2 text-3xl font-bold">{{ $salles->count() }}</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <p class="text-sm text-slate-500 dark:text-slate-400">Responsables</p>
                <p class="mt-2 text-3xl font-bold">{{ $responsables->count() }}</p>
            </article>
        </section>

        <section class="mb-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="border-b border-slate-200 p-5 dark:border-slate-800">
                <h2 class="text-xl font-bold">Affectation des salles</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Vérifiez le responsable associé à chaque salle.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                        <tr>
                            <th class="px-5 py-4">Salle</th>
                            <th class="px-5 py-4">Ville</th>
                            <th class="px-5 py-4">Responsable actuel</th>
                            <th class="px-5 py-4">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse ($salles as $salle)
                            <tr>
                                <td class="px-5 py-4 font-semibold">{{ $salle->name }}</td>
                                <td class="px-5 py-4 text-sm text-slate-600 dark:text-slate-300">{{ $salle->city ?? 'Non renseignée' }}</td>
                                <td class="px-5 py-4 text-sm">{{ $salle->responsable->name ?? 'Non affectée' }}</td>
                                <td class="px-5 py-4">
                                    <a href="{{ route('salle.edit', $salle->id) }}" class="rounded-lg bg-primary/10 px-3 py-2 text-sm font-semibold text-primary">
                                        Affecter / Modifier
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-8 text-center text-slate-500 dark:text-slate-400">Aucune salle enregistrée.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="mb-8 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-xl font-bold">Responsables et salles affectées</h2>
            <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($responsables as $responsable)
                    <article class="rounded-xl border border-slate-200 p-4 dark:border-slate-700">
                        <p class="font-semibold">{{ $responsable->name }}</p>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $responsable->salles_count }} salle(s)</p>
                    </article>
                @empty
                    <p class="text-sm text-slate-500 dark:text-slate-400">Aucun responsable enregistré.</p>
                @endforelse
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="border-b border-slate-200 p-5 dark:border-slate-800">
                <h2 class="text-xl font-bold">Demandes d’inscription en attente</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Examinez les informations avant d’approuver la publication.</p>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($pendingResponsables as $responsable)
                    <article class="grid gap-5 p-5 lg:grid-cols-[minmax(12rem,0.8fr)_minmax(0,2fr)_auto] lg:items-start">
                        <div>
                            <h3 class="font-bold">{{ $responsable->name }}</h3>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $responsable->phone ?? 'Téléphone non renseigné' }}</p>
                            <p class="text-sm text-slate-500 dark:text-slate-400">{{ $responsable->email }}</p>
                        </div>
                        <div class="space-y-4">
                            @foreach ($responsable->salles as $salle)
                                <div class="rounded-xl bg-slate-50 p-4 dark:bg-slate-800/70">
                                    <div class="flex flex-wrap items-start justify-between gap-2">
                                        <h4 class="font-semibold">{{ $salle->name }}</h4>
                                        <span class="rounded-full bg-primary/10 px-3 py-1 text-xs font-bold uppercase text-primary">{{ ucfirst($salle->gamme) }}</span>
                                    </div>
                                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">
                                        {{ $salle->categorie->name ?? 'Catégorie non renseignée' }} · {{ $salle->capacity }} places · {{ number_format((float) $salle->price, 0, ',', ' ') }} FCFA
                                    </p>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                        {{ $salle->address }}, {{ $salle->city }} · {{ $salle->installment_count }} tranche(s)
                                    </p>
                                    <p class="mt-2 text-sm">{{ $salle->description }}</p>
                                    @if ($salle->image_urls)
                                        <div class="mt-3 flex flex-wrap gap-2">
                                            @foreach ($salle->image_urls as $imageUrl)
                                                <a href="{{ $imageUrl }}" target="_blank" rel="noopener noreferrer" class="text-sm font-semibold text-primary hover:underline">Voir une photo</a>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <div class="flex flex-wrap gap-2 lg:flex-col">
                            <form method="POST" action="{{ route('responsable.approve', $responsable->id) }}">
                                @csrf
                                <button class="w-full rounded-xl bg-green-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-green-700">Approuver</button>
                            </form>
                            <form method="POST" action="{{ route('responsable.reject', $responsable->id) }}">
                                @csrf
                                <button class="w-full rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700">Refuser</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <p class="p-8 text-center text-sm text-slate-500 dark:text-slate-400">Aucune demande en attente.</p>
                @endforelse
            </div>
        </section>
    </div>
</main>
@endsection
