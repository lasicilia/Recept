
@extends('layouts.base')

@section('content')

<div class="min-h-screen bg-background-light dark:bg-background-dark flex">

    {{-- MENU LATÉRAL --}}
    <aside class="hidden md:flex flex-col w-64 bg-white dark:bg-slate-900 border-r border-slate-100 dark:border-slate-800 min-h-screen">

        <div class="p-6 border-b border-slate-100 dark:border-slate-800">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-primary">
                RECEPT<span class="text-secondary">.</span>
            </a>
            <p class="text-xs text-slate-400 mt-1">Mes réservations</p>
        </div>

        <nav class="flex-1 p-4 space-y-2">

            <p class="text-xs font-bold uppercase text-slate-400 px-3 mb-3">
                Menu principal
            </p>

            <a href="{{ route('client.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl bg-primary/10 text-primary font-semibold">
                <span class="material-icons-outlined">dashboard</span>
                Mon espace
            </a>

            <a href="{{ route('reservation.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-primary/10 hover:text-primary transition">
                <span class="material-icons-outlined">calendar_month</span>
                Mes événements
            </a>

            <a href="{{ route('salle.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-primary/10 hover:text-primary transition">
                <span class="material-icons-outlined">meeting_room</span>
                Explorer nos lieux
            </a>

            <a href="{{ route('home') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-primary/10 hover:text-primary transition">
                <span class="material-icons-outlined">home</span>
                Accueil RECEPT
            </a>

        </nav>

        <div class="p-4 border-t border-slate-100 dark:border-slate-800">

            <div class="flex items-center gap-3 px-3 py-3 mb-3">
                <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                    <span class="material-icons-outlined">person</span>
                </div>

                <div class="min-w-0">
                    <p class="font-semibold text-sm truncate text-slate-800 dark:text-white">
                        {{ $user->name }}
                    </p>
                    <p class="text-xs text-slate-400">Client</p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 transition">
                    <span class="material-icons-outlined">logout</span>
                    Déconnexion
                </button>
            </form>

        </div>
    </aside>


    {{-- CONTENU PRINCIPAL --}}
    <main class="flex-1 min-w-0">

        {{-- EN-TÊTE --}}
        <header class="bg-white dark:bg-slate-900 border-b border-slate-100 dark:border-slate-800 px-6 md:px-10 py-5">

            <div class="flex flex-wrap items-center justify-between gap-4">

                <div>
                    <p class="text-sm text-slate-400">Mes activités</p>
                    <h1 class="text-2xl font-bold text-slate-800 dark:text-white mt-1">
                        Bonjour, {{ $user->name }} !
                    </h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                        Heureux de vous retrouver chez RECEPT.
                    </p>
                </div>

                <a href="{{ route('salle.index') }}"
                   class="inline-flex items-center gap-2 bg-primary text-white px-5 py-3 rounded-xl font-semibold hover:bg-secondary transition shadow-lg shadow-primary/20">
                    <span class="material-icons-outlined">search</span>
                    Trouver le lieu idéal
                </a>

                <button
                    type="button"
                    id="theme-toggle"
                    class="p-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-200 hover:text-primary transition"
                    aria-label="Changer le thème">
                    <span class="material-icons-outlined dark:hidden">dark_mode</span>
                    <span class="material-icons-outlined hidden dark:inline">light_mode</span>
                </button>

            </div>

        </header>


        <div class="p-6 md:p-10 max-w-7xl mx-auto">

            {{-- INTRODUCTION --}}
            <div class="mb-8">
                <h2 class="text-xl font-bold text-slate-800 dark:text-white">
                    Mon espace
                </h2>
                <p class="text-slate-500 dark:text-slate-400 mt-1">
                    Retrouvez ici vos réservations et leur évolution.
                </p>
            </div>


            {{-- STATISTIQUES --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-5 mb-10">

                <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800">
                    <div class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                        <span class="material-icons-outlined">event_note</span>
                    </div>
                    <p class="text-sm text-slate-400 mt-4">Total réservations</p>
                    <p class="text-3xl font-bold text-slate-800 dark:text-white mt-1">{{ $totalReservations }}</p>
                </div>

                <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800">
                    <div class="w-11 h-11 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center">
                        <span class="material-icons-outlined">schedule</span>
                    </div>
                    <p class="text-sm text-slate-400 mt-4">En attente</p>
                    <p class="text-3xl font-bold text-slate-800 dark:text-white mt-1">{{ $reservationsEnAttente }}</p>
                </div>

                <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800">
                    <div class="w-11 h-11 rounded-xl bg-green-100 text-green-600 flex items-center justify-center">
                        <span class="material-icons-outlined">check_circle</span>
                    </div>
                    <p class="text-sm text-slate-400 mt-4">Confirmées</p>
                    <p class="text-3xl font-bold text-slate-800 dark:text-white mt-1">{{ $reservationsConfirmees }}</p>
                </div>

                <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800">
                    <div class="w-11 h-11 rounded-xl bg-red-100 text-red-600 flex items-center justify-center">
                        <span class="material-icons-outlined">cancel</span>
                    </div>
                    <p class="text-sm text-slate-400 mt-4">Refusées</p>
                    <p class="text-3xl font-bold text-slate-800 dark:text-white mt-1">{{ $reservationsRefusees }}</p>
                </div>

                <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800">
                    <div class="w-11 h-11 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center">
                        <span class="material-icons-outlined">event_busy</span>
                    </div>
                    <p class="text-sm text-slate-400 mt-4">Annulées</p>
                    <p class="text-3xl font-bold text-slate-800 dark:text-white mt-1">{{ $reservationsAnnulees }}</p>
                </div>

            </div>


            {{-- DERNIÈRES RÉSERVATIONS --}}
            <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800 overflow-hidden">

                <div class="p-6 flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 dark:border-slate-800">

                    <div>
                        <h2 class="text-lg font-bold text-slate-800 dark:text-white">
                            Mes dernières réservations
                        </h2>
                        <p class="text-sm text-slate-400 mt-1">
                            Consultez l'état de vos demandes récentes.
                        </p>
                    </div>

                    <a href="{{ route('reservation.index') }}"
                       class="text-primary font-semibold text-sm hover:text-secondary transition">
                        Voir tout
                    </a>

                </div>


                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead class="bg-slate-50 dark:bg-slate-800/50">
                            <tr>
                                <th class="px-6 py-4 text-xs uppercase text-slate-400 font-bold">Salle</th>
                                <th class="px-6 py-4 text-xs uppercase text-slate-400 font-bold">Date</th>
                                <th class="px-6 py-4 text-xs uppercase text-slate-400 font-bold">Heure</th>
                                <th class="px-6 py-4 text-xs uppercase text-slate-400 font-bold">Statut</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">

                            @forelse ($dernieresReservations as $reservation)

                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition">

                                    <td class="px-6 py-5">
                                        <span class="font-semibold text-slate-800 dark:text-white">
                                            {{ $reservation->salle->name ?? 'Salle non renseignée' }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-5 text-sm text-slate-500 dark:text-slate-400">
                                        {{ $reservation->start_date ? \Illuminate\Support\Carbon::parse($reservation->start_date)->format('d/m/Y') : 'Non renseignée' }}
                                    </td>

                                    <td class="px-6 py-5 text-sm text-slate-500 dark:text-slate-400">
                                        {{ $reservation->start_time ?? '--:--' }}
                                    </td>

                                    <td class="px-6 py-5">

                                        @if ($reservation->status === 'pending')
                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400">
                                                En attente
                                            </span>
                                        @elseif ($reservation->status === 'success')
                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400">
                                                Confirmée
                                            </span>
                                        @elseif ($reservation->status === 'failed')
                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400">
                                                Refusée
                                            </span>
                                        @elseif ($reservation->status === 'cancelled')
                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                                                Annulée
                                            </span>
                                        @else
                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                                                {{ $reservation->status }}
                                            </span>
                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="px-6 py-14 text-center">

                                        <span class="material-icons-outlined text-5xl text-slate-300">
                                            event_busy
                                        </span>

                                        <h3 class="font-bold text-slate-700 dark:text-white mt-3">
                                            Aucune réservation pour le moment
                                        </h3>

                                        <p class="text-sm text-slate-400 mt-2">
                                            Découvrez nos salles et faites votre première réservation.
                                        </p>

                                        <a href="{{ route('salle.index') }}"
                                           class="inline-flex items-center gap-2 mt-5 bg-primary text-white px-5 py-3 rounded-xl font-semibold hover:bg-secondary transition">
                                            Explorer nos lieux
                                        </a>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </main>

</div>

@endsection
