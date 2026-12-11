@extends('layouts.base')

@section('content')
<section class="min-h-screen bg-background-light px-4 py-16 dark:bg-background-dark sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl">
        <div class="mb-10 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-primary">Catégorie</p>
                <h1 class="mt-2 text-3xl font-bold">{{ $category->name }}</h1>
                @if ($category->description)
                    <p class="mt-2 max-w-2xl text-slate-500 dark:text-slate-400">{{ $category->description }}</p>
                @endif
            </div>
            <a href="{{ route('salle.index', ['categorie_id' => $category->id]) }}"
               class="rounded-xl bg-primary px-5 py-3 text-center font-semibold text-white hover:bg-secondary">
                Toutes les salles de cette catégorie
            </a>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($salles as $salle)
                <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <img src="{{ $salle->image_urls[0] ?? 'https://via.placeholder.com/640x360' }}"
                         alt="{{ $salle->name }}"
                         class="h-52 w-full object-cover">
                    <div class="p-5">
                        <div class="flex items-start justify-between gap-3">
                            <h2 class="text-lg font-bold">{{ $salle->name }}</h2>
                            <span class="rounded-full bg-primary/10 px-3 py-1 text-xs font-bold uppercase text-primary">
                                {{ strtoupper($salle->gamme ?? 'standard') }}
                            </span>
                        </div>
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                            {{ $salle->city ?? 'Ville non renseignée' }} · {{ $salle->capacity }} personnes
                        </p>
                        <p class="mt-3 text-lg font-bold text-primary">
                            {{ number_format((float) $salle->price, 0, ',', ' ') }} FCFA
                        </p>
                        <a href="{{ route('salle.show', $salle->id) }}"
                           class="mt-4 inline-flex rounded-xl bg-primary/10 px-4 py-2 font-semibold text-primary hover:bg-primary hover:text-white">
                            Voir la salle
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-slate-300 p-10 text-center dark:border-slate-700">
                    <h2 class="text-lg font-semibold">Aucune salle publiée dans cette catégorie</h2>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                        Les salles apparaîtront ici après validation par l’administrateur.
                    </p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">{{ $salles->links() }}</div>
    </div>
</section>
@endsection
