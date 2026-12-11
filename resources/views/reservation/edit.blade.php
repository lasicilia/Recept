@extends('layouts.base')

@section('content')

<section class="py-16 bg-background-light dark:bg-background-dark min-h-screen">

```
<div class="max-w-3xl mx-auto px-4">

    {{-- En-tête --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900 dark:text-white">
            Modifier la réservation
        </h1>

        <p class="mt-2 text-slate-500 dark:text-slate-400">
            Modifiez les informations de votre réservation ci-dessous.
        </p>
    </div>

    {{-- Carte du formulaire --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-6 md:p-8">

        {{-- Messages d'erreur --}}
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700">
                <strong>Attention :</strong>

                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('reservation.update', $reservation->id) }}"
            method="POST"
        >

            @csrf
            @method('PUT')

            {{-- Dates --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                {{-- Date de début --}}
                <div>
                    <label
                        for="start_date"
                        class="block mb-2 text-sm font-semibold text-slate-700 dark:text-slate-200"
                    >
                        Date de début
                    </label>

                    <input
                        type="date"
                        name="start_date"
                        id="start_date"
                        value="{{ old('start_date', $reservation->start_date ?? $reservation->date) }}"
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-primary outline-none"
                        required
                    >
                </div>

                {{-- Date de fin --}}
                <div>
                    <label
                        for="end_date"
                        class="block mb-2 text-sm font-semibold text-slate-700 dark:text-slate-200"
                    >
                        Date de fin
                    </label>

                    <input
                        type="date"
                        name="end_date"
                        id="end_date"
                        value="{{ old('end_date', $reservation->end_date ?? $reservation->date) }}"
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-primary outline-none"
                        required
                    >
                </div>

            </div>

            {{-- Horaires --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                {{-- Heure de début --}}
                <div>
                    <label
                        for="start_time"
                        class="block mb-2 text-sm font-semibold text-slate-700 dark:text-slate-200"
                    >
                        Heure de début
                    </label>

                    <input
                        type="time"
                        name="start_time"
                        id="start_time"
                        value="{{ old('start_time', $reservation->start_time) }}"
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-primary outline-none"
                        required
                    >
                </div>

                {{-- Heure de fin --}}
                <div>
                    <label
                        for="end_time"
                        class="block mb-2 text-sm font-semibold text-slate-700 dark:text-slate-200"
                    >
                        Heure de fin
                    </label>

                    <input
                        type="time"
                        name="end_time"
                        id="end_time"
                        value="{{ old('end_time', $reservation->end_time) }}"
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-primary outline-none"
                        required
                    >
                </div>

            </div>

            {{-- Client --}}
            <div class="mb-6">

                <label
                    for="client_id"
                    class="block mb-2 text-sm font-semibold text-slate-700 dark:text-slate-200"
                >
                    Client
                </label>

                <select
                    name="client_id"
                    id="client_id"
                    class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-primary outline-none"
                    required
                >

                    <option value="">
                        -- Sélectionner un client --
                    </option>

                    @foreach ($clients as $client)
                        <option
                            value="{{ $client->id }}"
                            {{ old('client_id', $reservation->client_id) == $client->id ? 'selected' : '' }}
                        >
                            {{ $client->name }}
                        </option>
                    @endforeach

                </select>

            </div>

            {{-- Salle --}}
            <div class="mb-8">

                <label
                    for="salle_id"
                    class="block mb-2 text-sm font-semibold text-slate-700 dark:text-slate-200"
                >
                    Salle
                </label>

                <select
                    name="salle_id"
                    id="salle_id"
                    class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-primary outline-none"
                    required
                >

                    <option value="">
                        -- Sélectionner une salle --
                    </option>

                    @foreach ($salles as $salle)
                        <option
                            value="{{ $salle->id }}"
                            {{ old('salle_id', $reservation->salle_id) == $salle->id ? 'selected' : '' }}
                        >
                            {{ $salle->name }}
                        </option>
                    @endforeach

                </select>

            </div>

            {{-- Boutons --}}
            <div class="flex flex-col-reverse sm:flex-row sm:justify-between gap-4">

                <a
                    href="{{ route('reservation.index') }}"
                    class="w-full sm:w-auto text-center px-6 py-3 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-200 font-semibold hover:bg-slate-100 dark:hover:bg-slate-800 transition"
                >
                    Retour
                </a>

                <button
                    type="submit"
                    class="w-full sm:w-auto px-6 py-3 rounded-xl bg-primary hover:bg-violet-700 text-white font-bold transition"
                >
                    Enregistrer les modifications
                </button>

            </div>

        </form>

    </div>

</div>
```

</section>

@endsection


