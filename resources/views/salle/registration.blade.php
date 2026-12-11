@extends('layouts.base')

@section('content')
<section class="min-h-screen bg-background-light px-4 py-12 text-slate-900 dark:bg-background-dark dark:text-slate-100">
    <div class="mx-auto max-w-4xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 md:p-10">
        <h1 class="text-3xl font-bold mb-2">Inscrire ma salle</h1>
        <p class="mb-8 text-slate-500 dark:text-slate-400">
            Complétez les informations de la salle puis celles du responsable.
        </p>

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700 dark:border-red-800 dark:bg-red-950/40 dark:text-red-300">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('responsable.registration.submit') }}" method="POST" enctype="multipart/form-data" class="space-y-10">
            @csrf

            <div>
                <h2 class="text-xl font-bold mb-5">1. Informations sur la salle</h2>
                <div class="grid md:grid-cols-2 gap-5">
                    <div>
                        <label class="block mb-2">Nom de la salle</label>
                        <input name="name" value="{{ old('name') }}" required class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>
                    <div>
                        <label class="block mb-2">Catégorie</label>
                        <select name="categorie_id" required class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">Choisir une catégorie</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('categorie_id') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block mb-2">Description</label>
                        <textarea name="description" rows="4" required class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">{{ old('description') }}</textarea>
                    </div>
                    <div>
                        <label class="block mb-2">Capacité d'accueil</label>
                        <input type="number" min="1" name="capacity" value="{{ old('capacity') }}" required class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>
                    <div>
                        <label class="block mb-2">Prix de location (FCFA)</label>
                        <input type="number" min="0" step="0.01" name="price" value="{{ old('price') }}" required class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>
                    <div>
                        <label class="block mb-2">Nombre de tranches du prix</label>
                        <input type="number" min="1" max="12" name="installment_count" value="{{ old('installment_count', 1) }}" required class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Le prix sera réparti en parts égales. La première tranche sera due à la confirmation et la totalité avant l’événement.</p>
                    </div>
                    <div>
                        <label class="block mb-2">Adresse</label>
                        <input name="address" value="{{ old('address') }}" required class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>
                    <div>
                        <label class="block mb-2">Ville</label>
                        <input name="city" value="{{ old('city') }}" required class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>
                    <div>
                        <label class="block mb-2">Gamme</label>
                        <select name="gamme" required class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="standard" @selected(old('gamme', 'standard') === 'standard')>Standard</option>
                            <option value="vip" @selected(old('gamme') === 'vip')>VIP</option>
                        </select>
                    </div>
                    <div>
                        <label class="block mb-2">Photos de la salle</label>
                        <input type="file" name="images[]" accept="image/*" multiple class="w-full text-slate-700 dark:text-slate-300">
                    </div>
                    <div>
                        <label class="block mb-2">Caution exigée ?</label>
                        <select id="requires_caution" name="requires_caution" required class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="0" @selected(old('requires_caution') === '0')>Non</option>
                            <option value="1" @selected(old('requires_caution') === '1')>Oui</option>
                        </select>
                    </div>
                    <div>
                        <label class="block mb-2">Montant de la caution (FCFA)</label>
                        <input id="caution_amount" type="number" min="0" step="0.01" name="caution_amount" value="{{ old('caution_amount') }}" class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>
                </div>
            </div>

            <div>
                <h2 class="text-xl font-bold mb-5">2. Informations sur le responsable</h2>
                <div class="grid md:grid-cols-2 gap-5">
                    <div>
                        <label class="block mb-2">Nom et prénom</label>
                        <input name="responsable_name" value="{{ old('responsable_name') }}" required class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>
                    <div>
                        <label class="block mb-2">Numéro de téléphone</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" required class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>
                    <div>
                        <label class="block mb-2">Adresse e-mail</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>
                    <div>
                        <label class="block mb-2">Mot de passe</label>
                        <input type="password" name="password" minlength="8" required class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block mb-2">Confirmation du mot de passe</label>
                        <input type="password" name="password_confirmation" minlength="8" required class="w-full rounded-xl border-slate-300 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full rounded-xl bg-violet-600 hover:bg-violet-500 px-6 py-4 font-bold">
                Soumettre ma demande
            </button>
        </form>
    </div>
</section>
@endsection
