@extends('layouts.base')

@section('content')

<section class="py-24 bg-background-light dark:bg-background-dark min-h-screen">

    <div class="max-w-7xl mx-auto px-4">

        {{-- En-tête --}}
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-10">

            <div>
                <h1 class="text-4xl font-bold text-slate-900 dark:text-white">
                    Mes réservations
                </h1>

                <p class="text-slate-500 dark:text-slate-400 mt-2">
                    Retrouvez toutes les réservations enregistrées.
                </p>
            </div>

            <a
                href="{{ route('reservation.create') }}"
                class="px-5 py-3 rounded-xl bg-primary hover:bg-violet-700 text-white font-bold transition-all"
            >
                + Nouvelle réservation
            </a>

        </div>

        {{-- Message succès --}}
        @if(session('success'))

            <div class="mb-6 p-4 rounded-xl bg-primary/10 border border-primary/20 text-primary font-medium">
                {{ session('success') }}
            </div>

        @endif

        {{-- Tableau --}}
        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">

            <div class="overflow-x-auto">

                <table class="w-full">

                    {{-- En-tête du tableau --}}
                    <thead class="bg-primary">

                        <tr>

                            <th class="p-4 text-left text-white font-bold">
                                Période
                            </th>

                            <th class="p-4 text-left text-white font-bold">
                                Horaire
                            </th>

                            <th class="p-4 text-left text-white font-bold">
                                Durée
                            </th>

                            <th class="p-4 text-left text-white font-bold">
                                Client
                            </th>

                            <th class="p-4 text-left text-white font-bold">
                                Salle
                            </th>

                            <th class="p-4 text-left text-white font-bold">
                                Statut
                            </th>

                            <th class="p-4 text-left text-white font-bold">
                                Actions
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($reservations as $reservation)

                            @php
                                $debut = \Carbon\Carbon::parse(
                                    ($reservation->start_date ?? $reservation->date)
                                    . ' '
                                    . $reservation->start_time
                                );

                                $fin = \Carbon\Carbon::parse(
                                    ($reservation->end_date ?? $reservation->date)
                                    . ' '
                                    . $reservation->end_time
                                );

                                $duree = $debut->diff($fin);
                            @endphp

                            <tr class="border-t border-slate-200 dark:border-slate-800">

                                {{-- Période --}}
                                <td class="p-4 text-slate-900 dark:text-slate-100">

                                    <div class="font-semibold">
                                        {{ $debut->format('d/m/Y') }}
                                    </div>

                                    @if($debut->format('Y-m-d') != $fin->format('Y-m-d'))

                                        <div class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                            au {{ $fin->format('d/m/Y') }}
                                        </div>

                                    @endif

                                </td>


                                {{-- Horaire --}}
                                <td class="p-4 text-slate-900 dark:text-slate-100">

                                    {{ $debut->format('H:i') }}
                                    -
                                    {{ $fin->format('H:i') }}

                                </td>


                                {{-- Durée --}}
                                <td class="p-4 text-slate-900 dark:text-slate-100">

                                    @if($duree->d > 0)
                                        {{ $duree->d }}
                                        jour{{ $duree->d > 1 ? 's' : '' }}
                                    @endif

                                    @if($duree->h > 0)
                                        {{ $duree->h }} h
                                    @endif

                                    @if($duree->i > 0)
                                        {{ $duree->i }} min
                                    @endif

                                    @if($duree->d == 0 && $duree->h == 0 && $duree->i == 0)
                                        Moins d'une minute
                                    @endif

                                </td>


                                {{-- Client --}}
                                <td class="p-4 text-slate-900 dark:text-slate-100">
                                    {{ $reservation->client->name ?? 'Non renseigné' }}
                                </td>


                                {{-- Salle --}}
                                <td class="p-4 text-slate-900 dark:text-slate-100">
                                    {{ $reservation->salle->name ?? 'Non renseignée' }}
                                </td>


                                {{-- Statut --}}
                                <td class="p-4">

                                    @if($reservation->status === 'pending')

                                        <span class="inline-flex px-3 py-1 rounded-full bg-primary/10 text-primary text-xs font-bold">
                                            En attente
                                        </span>

                                    @elseif($reservation->status === 'success')

                                        <span class="inline-flex px-3 py-1 rounded-full bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-xs font-bold">
                                            Acceptée
                                        </span>

                                    @elseif($reservation->status === 'failed')

                                        <span class="inline-flex px-3 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-xs font-bold">
                                            Refusée
                                        </span>

                                    @else

                                        <span class="inline-flex px-3 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-xs font-bold">
                                            {{ $reservation->status }}
                                        </span>

                                    @endif

                                </td>


                                {{-- Actions --}}
                                <td class="p-4">

                                    <div class="flex flex-wrap gap-2">

                                        <a
                                            href="{{ route('reservation.show', $reservation->id) }}"
                                            class="px-3 py-2 rounded-lg bg-primary/10 text-primary font-medium hover:bg-primary/20 transition-all"
                                        >
                                            Voir
                                        </a>

                                        <a
                                            href="{{ route('reservation.edit', $reservation->id) }}"
                                            class="px-3 py-2 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 font-medium hover:bg-slate-200 dark:hover:bg-slate-700 transition-all"
                                        >
                                            Modifier
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('reservation.destroy', $reservation->id) }}"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                onclick="return confirm('Voulez-vous vraiment supprimer cette réservation ?')"
                                                class="px-3 py-2 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-medium hover:bg-slate-200 dark:hover:bg-slate-700 transition-all"
                                            >
                                                Supprimer
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="7"
                                    class="p-10 text-center text-slate-500 dark:text-slate-400"
                                >
                                    Aucune réservation enregistrée.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</section>

@endsection
