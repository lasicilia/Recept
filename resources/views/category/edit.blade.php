@extends('layouts.base')

@section('content')
<section class="min-h-screen bg-background-light px-4 py-16 dark:bg-background-dark sm:px-6 lg:px-8">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('category.index') }}" class="text-sm font-semibold text-primary hover:underline">
            ← Retour aux catégories
        </a>
        <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-8">
            <h1 class="text-3xl font-bold">Modifier la catégorie</h1>
            <p class="mt-2 text-slate-500 dark:text-slate-400">{{ $category->name }}</p>

            @if ($errors->any())
                <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700 dark:border-red-800 dark:bg-red-950/40 dark:text-red-300">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('category.update', $category->id) }}" method="POST" class="mt-8 space-y-5">
                @csrf
                @method('PUT')
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold">Nom de la catégorie</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required
                           class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                </div>
                <div>
                    <label for="description" class="mb-2 block text-sm font-semibold">Description</label>
                    <textarea id="description" name="description" rows="4"
                              class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">{{ old('description', $category->description) }}</textarea>
                </div>
                <div>
                    <label for="image" class="mb-2 block text-sm font-semibold">Image (URL)</label>
                    <input type="text" id="image" name="image" value="{{ old('image', $category->image) }}"
                           class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                </div>
                <div class="flex flex-wrap gap-3 pt-2">
                    <button type="submit" class="rounded-xl bg-primary px-5 py-3 font-semibold text-white hover:bg-secondary">
                        Enregistrer les modifications
                    </button>
                    <a href="{{ route('category.index') }}" class="rounded-xl border border-slate-300 px-5 py-3 font-semibold dark:border-slate-700">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection