php
@extends('layouts.base')

@section('content')
    {{-- BANDEAU PRINCIPAL --}}
    <section class="hero-gradient min-h-[700px] flex items-center pt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="max-w-4xl mx-auto text-center">

                <div class="inline-flex items-center px-3 py-1 rounded-full bg-primary/20 backdrop-blur-sm border border-primary/30 text-white text-xs font-semibold mb-6">
                    <span class="material-icons-outlined text-xs mr-2">stars</span>
                    Salles d'exception pour moments inoubliables
                </div>

                <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                    Trouvez l'endroit idéal pour votre réception
                </h1>

                <p class="text-xl text-slate-200 mb-12 max-w-xl mx-auto">
                    Découvrez une sélection exclusive de salles de luxe, châteaux et domaines pour tous vos événements privés et professionnels.
                </p>

                {{-- BARRE DE RECHERCHE --}}
                <form action="{{ route('salle.index') }}" method="GET"
                    class="bg-white dark:bg-slate-800 p-2 md:p-3 rounded-2xl shadow-2xl flex flex-col md:flex-row items-center gap-2 max-w-4xl mx-auto">

                    <div class="flex-1 w-full grid grid-cols-1 md:grid-cols-3 gap-2">

                        {{-- LOCALISATION --}}
                        <div class="flex items-center px-4 py-3 border-r border-slate-100 dark:border-slate-700">
                            <span class="material-icons-outlined text-primary mr-3">location_on</span>

                            <div class="flex flex-col text-left w-full">
                                <label for="city" class="text-[10px] uppercase font-bold text-slate-400">
                                    Localisation
                                </label>

                                <input
                                    id="city"
                                    name="city"
                                    class="bg-transparent border-none p-0 focus:ring-0 text-sm font-semibold w-full"
                                    placeholder="Où allez-vous ?"
                                    type="text"
                                    value="{{ request('city') }}"
                                />
                            </div>
                        </div>

                        {{-- DATE --}}
                        <div class="flex items-center px-4 py-3 border-r border-slate-100 dark:border-slate-700">
                            <span class="material-icons-outlined text-primary mr-3">calendar_month</span>

                            <div class="flex flex-col text-left w-full">
                                <label for="date" class="text-[10px] uppercase font-bold text-slate-400">
                                    Date
                                </label>

                                <input
                                    id="date"
                                    name="date"
                                    class="bg-transparent border-none p-0 focus:ring-0 text-sm font-semibold w-full"
                                    type="date"
                                    value="{{ request('date') }}"
                                />
                            </div>
                        </div>

                        {{-- NOMBRE D'INVITÉS --}}
                        <div class="flex items-center px-4 py-3">
                            <span class="material-icons-outlined text-primary mr-3">groups</span>

                            <div class="flex flex-col text-left w-full">
                                <label for="guests" class="text-[10px] uppercase font-bold text-slate-400">
                                    Invités
                                </label>

                                <input
                                    id="guests"
                                    name="guests"
                                    class="bg-transparent border-none p-0 focus:ring-0 text-sm font-semibold w-full"
                                    placeholder="Nombre de convives"
                                    type="number"
                                    min="1"
                                    value="{{ request('guests') }}"
                                />
                            </div>
                        </div>

                    </div>

                    <button
                        type="submit"
                        class="w-full md:w-auto bg-primary text-white px-10 py-4 rounded-xl font-bold flex items-center justify-center gap-2 hover:bg-secondary transition-all">

                        <span class="material-icons-outlined">search</span>
                        Rechercher
                    </button>

                </form>

            </div>
        </div>
    </section>


    {{-- CATÉGORIES --}}
    <section class="py-20 bg-background-light dark:bg-background-dark">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold mb-2">
                    Parcourez par Catégorie
                </h2>

                <p class="text-slate-500 dark:text-slate-400">
                    Trouvez le type de lieu qui correspond parfaitement à votre événement
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-8">

                @foreach ($categories as $category)

                    <a href="{{ route('category.show', $category->id) }}"
                       class="flex flex-col items-center group">

                        <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-white dark:border-slate-700 shadow-lg group-hover:scale-110 transition-transform duration-300">

                            <img
                                alt="{{ $category->name }}"
                                class="w-full h-full object-cover"
                                src="{{ $category->image ?: 'https://via.placeholder.com/200' }}"
                            />
                        </div>

                        <h3 class="mt-4 font-bold">
                            {{ $category->name }}
                        </h3>

                        <p class="text-xs text-slate-400 text-center">
                            {{ $category->description }}
                        </p>

                    </a>

                @endforeach

            </div>
        </div>
    </section>


    {{-- SALLES À LA UNE --}}
    <section class="py-20 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex justify-between items-end mb-12">

                <div>
                    <h2 class="text-3xl font-bold mb-2">
                        Salles à la Une
                    </h2>

                    <p class="text-slate-500 dark:text-slate-400">
                        Nos meilleures recommandations sélectionnées pour vous
                    </p>
                </div>

                <div class="hidden md:flex gap-2">
                    @foreach ($categories->take(3) as $category)
                        <a href="{{ route('category.show', $category->id) }}"
                           class="px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-full hover:bg-primary hover:text-white transition-all text-sm font-medium">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </div>


            {{-- CARTES DES SALLES --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                @forelse ($salles as $salle)

                    <div class="group bg-white dark:bg-slate-800 rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-100 dark:border-slate-700">

                        {{-- IMAGE --}}
                        <div class="relative h-48 overflow-hidden">

                            <img
                                alt="{{ $salle->name }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                src="{{ $salle->image_urls[0] ?? 'https://via.placeholder.com/400x300' }}"
                            />

                            @php($bookedUntil = $salle->booked_until)
                            @if($bookedUntil)
                                <span class="absolute bottom-3 left-3 rounded-full bg-red-600 px-3 py-1 text-xs font-semibold text-white">
                                    Réservée jusqu'au {{ \Illuminate\Support\Carbon::parse($bookedUntil)->format('d/m/Y') }}
                                </span>
                            @endif

                            @if ($loop->iteration % 3 == 0)

                                <div class="absolute top-3 left-3 bg-white/90 dark:bg-slate-900/90 px-2 py-0.5 rounded-full text-[9px] font-bold uppercase text-primary shadow-sm">
                                    Coup de cœur
                                </div>

                            @endif

                        </div>


                        {{-- INFORMATIONS --}}
                        <div class="p-4">

                            <div class="flex justify-between items-start mb-2">

                                <div class="min-w-0">

                                    <h3 class="text-base font-bold group-hover:text-primary transition-colors truncate">
                                        {{ $salle->name }}
                                    </h3>

                                    <div class="flex items-center text-slate-400 text-xs mt-0.5">

                                        <span class="material-icons-outlined text-[10px] mr-1">
                                            location_on
                                        </span>
                                        {{ $salle->city ?? 'Lomé' }}
                                    </div>

                                    <p class="mt-2 text-xs font-semibold uppercase text-primary">
                                        Gamme {{ strtoupper($salle->gamme ?? 'standard') }}
                                    </p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        Paiement possible en {{ $salle->installment_count ?? 1 }} tranche(s)
                                    </p>
                                </div>

                                <div class="flex items-center gap-0.5 bg-slate-50 dark:bg-slate-700/50 px-1.5 py-0.5 rounded-lg shrink-0">

                                    <span class="material-icons-outlined text-yellow-500 text-xs">
                                        star
                                    </span>

                                    <span class="text-xs font-bold">4.9</span>

                                </div>

                            </div>


                            {{-- PRIX ET RÉSERVATION --}}
                            <div class="flex justify-between items-center mt-4">

                                <div>
                                    <span class="text-lg font-bold text-primary">
                                        {{ number_format((float) $salle->price, 0, ',', ' ') }} FCFA
                                    </span>

                                </div>

                                <a
                                    href="{{ route('salle.show', $salle->id) }}"
                                    class="bg-primary/10 text-primary px-3 py-1.5 rounded-xl text-xs font-bold hover:bg-primary hover:text-white transition-all">
                                    {{ $bookedUntil ? 'Voir la salle' : 'Réserver' }}
                                </a>

                            </div>

                        </div>
                    </div>

                @empty

                    <div class="col-span-full text-center py-12">

                        <span class="material-icons-outlined text-5xl text-slate-300">
                            location_off
                        </span>

                        <h3 class="text-xl font-bold mt-4">
                            Aucune salle disponible
                        </h3>

                        <p class="text-slate-500 mt-2">
                            Les salles apparaîtront ici lorsqu'elles seront disponibles.
                        </p>

                    </div>

                @endforelse

            </div>


            {{-- VOIR TOUTES LES SALLES --}}
            <div class="mt-12 text-center">

                <a
                    href="{{ route('salle.index') }}"
                    class="bg-slate-900 dark:bg-slate-100 text-white dark:text-slate-900 px-8 py-3 rounded-full font-bold hover:shadow-lg transition-all">
                    Voir toutes les salles
                </a>

            </div>

        </div>
    </section>

@endsection
