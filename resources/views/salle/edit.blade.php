@extends('layouts.base')

@section('content')
<section class="min-h-screen bg-background-light px-4 py-16 dark:bg-background-dark sm:px-6 lg:px-8">
    <div class="mx-auto max-w-4xl">
        <a href="{{ route('salle.index') }}" class="text-sm font-semibold text-primary hover:underline">← Retour aux salles</a>
        <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-8">
            <h1 class="text-3xl font-bold">Modifier la salle</h1>
            <p class="mt-2 text-slate-500 dark:text-slate-400">{{ $salle->name }}</p>

            @if ($errors->any())
                <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700 dark:border-red-800 dark:bg-red-950/40 dark:text-red-300">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('salle.update', $salle->id) }}" class="mt-8 grid gap-5 md:grid-cols-2">
                @csrf
                @method('PUT')
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold">Nom de la salle</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $salle->name) }}" required
                           class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                </div>
                <div>
                    <label for="categorie_id" class="mb-2 block text-sm font-semibold">Catégorie</label>
                    <select id="categorie_id" name="categorie_id" required class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('categorie_id', $salle->categorie_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label for="description" class="mb-2 block text-sm font-semibold">Description</label>
                    <textarea id="description" name="description" rows="4" class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">{{ old('description', $salle->description) }}</textarea>
                </div>
                <div>
                    <label for="capacity" class="mb-2 block text-sm font-semibold">Capacité</label>
                    <input type="number" id="capacity" name="capacity" min="1" value="{{ old('capacity', $salle->capacity) }}" required
                           class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                </div>
                <div>
                    <label for="price" class="mb-2 block text-sm font-semibold">Prix de location (FCFA)</label>
                    <input type="number" id="price" name="price" min="0" step="0.01" value="{{ old('price', $salle->price) }}" required
                           class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                </div>
                <div>
                    <label for="installment_count" class="mb-2 block text-sm font-semibold">Nombre de tranches</label>
                    <input type="number" id="installment_count" name="installment_count" min="1" max="12" value="{{ old('installment_count', $salle->installment_count ?? 1) }}" required
                           class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                </div>
                <div>
                    <label for="gamme" class="mb-2 block text-sm font-semibold">Gamme</label>
                    <select id="gamme" name="gamme" required class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        <option value="standard" @selected(old('gamme', $salle->gamme) === 'standard')>Standard</option>
                        <option value="vip" @selected(old('gamme', $salle->gamme) === 'vip')>VIP</option>
                    </select>
                </div>
                <div>
                    <label for="address" class="mb-2 block text-sm font-semibold">Adresse</label>
                    <input type="text" id="address" name="address" value="{{ old('address', $salle->address) }}"
                           class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                </div>
                <div>
                    <label for="city" class="mb-2 block text-sm font-semibold">Ville</label>
                    <input type="text" id="city" name="city" value="{{ old('city', $salle->city) }}"
                           class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                </div>
                @if (auth()->user()->role === 'admin')
                    <div>
                        <label for="responsable_id" class="mb-2 block text-sm font-semibold">Responsable de la salle</label>
                        <select id="responsable_id" name="responsable_id" required class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            @foreach ($responsables as $responsable)
                                <option value="{{ $responsable->id }}" @selected(old('responsable_id', $salle->responsable_id) == $responsable->id)>{{ $responsable->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div>
                    <label for="requires_caution" class="mb-2 block text-sm font-semibold">Caution exigée ?</label>
                    <select id="requires_caution" name="requires_caution" required class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        <option value="0" @selected(!old('requires_caution', $salle->requires_caution))>Non</option>
                        <option value="1" @selected((bool) old('requires_caution', $salle->requires_caution))>Oui</option>
                    </select>
                </div>
                <div>
                    <label for="caution_amount" class="mb-2 block text-sm font-semibold">Montant de la caution (FCFA)</label>
                    <input type="number" id="caution_amount" name="caution_amount" min="0" step="0.01" value="{{ old('caution_amount', $salle->caution_amount) }}"
                           class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                </div>
                <div class="md:col-span-2">
                    <label for="image" class="mb-2 block text-sm font-semibold">Image (URL)</label>
                    <input type="text" id="image" name="image" value="{{ old('image', $salle->image) }}"
                           class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                </div>
                <div class="md:col-span-2 flex flex-wrap gap-3 pt-2">
                    <button type="submit" class="rounded-xl bg-primary px-5 py-3 font-semibold text-white hover:bg-secondary">Enregistrer les modifications</button>
                    <a href="{{ route('salle.index') }}" class="rounded-xl border border-slate-300 px-5 py-3 font-semibold dark:border-slate-700">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection