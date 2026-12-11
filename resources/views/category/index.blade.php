@extends('layouts.base')

@section('content')
<section class="min-h-screen bg-background-light px-4 py-16 dark:bg-background-dark sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl">
        <header class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-primary">Administration</p>
                <h1 class="mt-2 text-3xl font-bold">Catégories</h1>
                <p class="mt-2 text-slate-500 dark:text-slate-400">Organisez les salles par type d’événement.</p>
            </div>
            <a href="{{ route('category.create') }}" class="rounded-xl bg-primary px-5 py-3 font-semibold text-white hover:bg-secondary">
                + Ajouter une catégorie
            </a>
        </header>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-green-700 dark:border-green-800 dark:bg-green-950/40 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                        <tr>
                            <th class="px-5 py-4">Nom</th>
                            <th class="px-5 py-4">Description</th>
                            <th class="px-5 py-4">Image</th>
                            <th class="px-5 py-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse ($categories as $category)
                            <tr>
                                <td class="px-5 py-4 font-semibold">{{ $category->name }}</td>
                                <td class="max-w-md px-5 py-4 text-sm text-slate-600 dark:text-slate-300">{{ $category->description }}</td>
                                <td class="px-5 py-4 text-sm text-slate-500 dark:text-slate-400">{{ $category->image ?: '—' }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('category.show', $category->id) }}" class="rounded-lg bg-primary/10 px-3 py-2 text-sm font-semibold text-primary">Voir</a>
                                        <a href="{{ route('category.edit', $category->id) }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold dark:border-slate-700">Modifier</a>
                                        <form action="{{ route('category.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Supprimer cette catégorie ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg bg-red-50 px-3 py-2 text-sm font-semibold text-red-600 dark:bg-red-950/40 dark:text-red-300">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-slate-500 dark:text-slate-400">Aucune catégorie enregistrée.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection