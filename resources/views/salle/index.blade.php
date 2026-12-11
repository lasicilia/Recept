@extends('layouts.base')

@section('content')

<section class="py-24 bg-background-light dark:bg-background-dark min-h-screen">


<div class="max-w-7xl mx-auto px-4">

    @php($selectedCategory = $categories->firstWhere('id', request('categorie_id')))

    <h1 class="text-4xl font-bold mb-4">
        {{ $selectedCategory ? 'Salles : ' . $selectedCategory->name : 'Nos salles' }}
    </h1>

    <p class="text-slate-500 mb-10">
        Découvrez tous nos lieux disponibles pour vos événements.
    </p>
      
<form action="{{ route('salle.index') }}" method="GET"
      class="bg-white p-5 rounded-2xl shadow-sm mb-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

    <input
        type="text"
        name="search"
        value="{{ request('search') }}"
        placeholder="Nom, ville ou mot-clé"
        class="border rounded-xl p-3 w-full"
    >

    <select name="categorie_id" class="border rounded-xl p-3 w-full">
        <option value="">Toutes les catégories</option>

        @foreach($categories as $categorie)
            <option value="{{ $categorie->id }}"
              {{ request('categorie_id') == $categorie->id ? 'selected' : '' }}>
              {{ $categorie->name }}
            </option>
        @endforeach
    </select>

    <input
        type="number"
        name="capacity"
        value="{{ request('capacity') }}"
        min="1"
        placeholder="Capacité minimale"
        class="border rounded-xl p-3 w-full"
    >

    <input
        type="text"
        name="city"
        value="{{ request('city') }}"
        placeholder="Ville"
        class="border rounded-xl p-3 w-full"
    >

    <input
        type="date"
        name="date"
        value="{{ request('date') }}"
        min="{{ now()->toDateString() }}"
        class="border rounded-xl p-3 w-full"
    >

    <input
        type="number"
        name="guests"
        value="{{ request('guests') }}"
        min="1"
        placeholder="Nombre de personnes"
        class="border rounded-xl p-3 w-full"
    >

    <input
        type="number"
        name="max_price"
        value="{{ request('max_price') }}"
        min="0"
        placeholder="Prix maximum (FCFA)"
        class="border rounded-xl p-3 w-full"
    >

    <div class="flex gap-3">
        <button type="submit"
                class="bg-primary text-white px-5 py-3 rounded-xl font-bold">
            Rechercher
        </button>

        <a href="{{ route('salle.index') }}"
           class="border px-5 py-3 rounded-xl">
            Réinitialiser
        </a>
    </div>
</form>


    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        @forelse($salles as $salle)

            <div class="bg-white rounded-3xl overflow-hidden shadow-sm border">

                <div class="h-48">

                    <img
                        src="{{ $salle->image_urls[0] ?? 'https://via.placeholder.com/400x300' }}"
                        alt="{{ $salle->name }}"
                        class="w-full h-full object-cover"
                    >

                </div>

                <div class="p-4">

                    <h3 class="text-base font-bold">
                        {{ $salle->name }}
                    </h3>

                    @php($bookedUntil = $salle->booked_until)
                    @if($bookedUntil)
                        <p class="mt-2 inline-block rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                            Réservée jusqu'au {{ \Illuminate\Support\Carbon::parse($bookedUntil)->format('d/m/Y') }}
                        </p>
                    @else
                        <p class="mt-2 inline-block rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                            Disponible
                        </p>
                    @endif

                    <p class="text-sm text-slate-400">
                        {{ $salle->city ?? 'Lomé' }}
                    </p>

                    <p class="text-xs font-semibold uppercase text-primary">
                        Gamme {{ strtoupper($salle->gamme ?? 'standard') }}
                    </p>
                    <p class="text-xs text-slate-500">
                        Paiement possible en {{ $salle->installment_count ?? 1 }} tranche(s)
                    </p>

                    <p class="text-lg font-bold text-primary mt-3">
                        {{ $salle->price }} FCFA
                    </p>

                    <div class="mt-4">

                        <a
                            href="{{ route('salle.show', $salle->id) }}"
                            class="inline-block px-4 py-2 rounded-xl text-xs font-bold bg-primary/10 text-primary"
                        >
                             Voir les détails 
                        </a>

                    </div>

                </div>

            </div>

        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-slate-300 p-10 text-center dark:border-slate-700">
                <h2 class="text-lg font-semibold">Aucune salle ne correspond à votre recherche</h2>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                    Essayez une autre catégorie, une autre date ou modifiez vos filtres.
                </p>
            </div>
        @endforelse

    </div>

</div>


</section>
  <div class="mt-8">
    {{ $salles->links() }}
</div>

@endsection
