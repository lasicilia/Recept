@extends('layouts.base')

@section('content')

<section class="py-24 bg-background-light dark:bg-background-dark min-h-screen">

    <div class="max-w-3xl mx-auto px-4">

        <h1 class="text-4xl font-bold mb-2">
            Nouvelle réservation
        </h1>

        <p class="text-slate-500 mb-8">
            Choisissez une salle et indiquez les informations de votre réservation.
        </p>

        {{-- Message de succès --}}
        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-100 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- Erreurs de validation --}}
        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-100 text-red-700">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border p-6">

            <form method="POST"
                  action="{{ route('reservation.store') }}"
                  id="reservation-form">

                @csrf

                {{-- Salle --}}
                <div class="mb-5">

                    <label for="salle_id" class="block font-semibold mb-2">
                        Salle <span class="text-red-500">*</span>
                    </label>

                    <select
                        id="salle_id"
                        name="salle_id"
                        class="w-full border rounded-xl p-3"
                        required
                    >

                        <option value="">
                            -- Choisir une salle --
                        </option>

                        @foreach($salles as $salle)
                            @php($bookedUntil = $salle->booked_until)

                            <option
                                value="{{ $salle->id }}"
                                @disabled($bookedUntil)
                                {{ (old('salle_id') ?? $salle_id ?? '') == $salle->id ? 'selected' : '' }}
                            >

                                {{ $salle->name }}
                                -
                                {{ $salle->city ?? 'Ville non précisée' }}
                                -
                                {{ number_format($salle->price, 0, ',', ' ') }} FCFA
                                @if($bookedUntil)
                                    (Réservée jusqu'au {{ \Illuminate\Support\Carbon::parse($bookedUntil)->format('d/m/Y') }})
                                @endif

                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Informations de la salle --}}
                <div class="mb-6 bg-slate-50 rounded-xl p-4" aria-live="polite">

                    <h3 class="font-bold mb-3">
                        Informations sur la salle
                    </h3>

                    <p id="salle-message" class="text-sm text-slate-600 mb-2">
                        Sélectionnez une salle pour consulter ses informations.
                    </p>

                    <div id="salle-info" class="hidden space-y-2 text-sm">

                        <p>
                            <strong>Description :</strong>
                            <span id="salle-description"></span>
                        </p>

                        <p>
                            <strong>Capacité :</strong>
                            <span id="salle-capacity"></span>
                            personnes
                        </p>

                        <p>
                            <strong>Ville :</strong>
                            <span id="salle-city"></span>
                        </p>

                        <p>
                            <strong>Adresse :</strong>
                            <span id="salle-address"></span>
                        </p>

                        <p>
                            <strong>Prix :</strong>
                            <span id="salle-price"></span>
                            FCFA
                        </p>

                    </div>

                </div>


                {{-- Date de début --}}
                <div class="mb-5">

                    <label for="start_date" class="block font-semibold mb-2">
                        Date de début <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="date"
                        id="start_date"
                        name="start_date"
                        value="{{ old('start_date') }}"
                        min="{{ date('Y-m-d') }}"
                        class="w-full border rounded-xl p-3"
                        required
                    >

                </div>


                {{-- Heure de début --}}
                <div class="mb-5">

                    <label for="start_time" class="block font-semibold mb-2">
                        Heure de début <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="time"
                        id="start_time"
                        name="start_time"
                        value="{{ old('start_time') }}"
                        class="w-full border rounded-xl p-3"
                        required
                    >

                </div>


                {{-- Date de fin --}}
                <div class="mb-5">

                    <label for="end_date" class="block font-semibold mb-2">
                        Date de fin <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="date"
                        id="end_date"
                        name="end_date"
                        value="{{ old('end_date') }}"
                        min="{{ date('Y-m-d') }}"
                        class="w-full border rounded-xl p-3"
                        required
                    >

                </div>


                {{-- Heure de fin --}}
                <div class="mb-5">

                    <label for="end_time" class="block font-semibold mb-2">
                        Heure de fin <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="time"
                        id="end_time"
                        name="end_time"
                        value="{{ old('end_time') }}"
                        class="w-full border rounded-xl p-3"
                        required
                    >

                    <p id="time-error"
                       class="hidden text-sm text-red-600 mt-2"
                       role="alert">
                        Pour une réservation le même jour, l'heure de fin doit être après l'heure de début.
                    </p>

                </div>


                {{-- Information durée --}}
                <div class="mb-6 p-4 rounded-xl bg-primary/10 text-sm text-slate-600">

                    Vous pouvez réserver une salle pour quelques heures
                    ou pour plusieurs jours.

                    <br>

                    Exemple :
                    <strong>29/09 à 10h → 01/10 à 18h</strong>.

                </div>


                {{-- Statut automatique --}}
                <div class="mb-6 p-4 rounded-xl bg-primary/10 text-sm text-slate-600">

                    Votre réservation sera enregistrée avec le statut
                    <strong>« En attente »</strong>
                    et devra être validée par le responsable de la salle.

                </div>


                {{-- Boutons --}}
                <div class="flex gap-3">

                    <button
                        type="submit"
                        id="submit-btn"
                        class="px-6 py-3 rounded-xl bg-primary text-white font-bold disabled:opacity-50 disabled:cursor-not-allowed"
                    >

                        <span id="submit-text">
                            Enregistrer la réservation
                        </span>

                    </button>

                    <a
                        href="{{ route('reservation.index') }}"
                        class="px-6 py-3 rounded-xl bg-slate-100 font-bold"
                    >
                        Annuler
                    </a>

                </div>

            </form>

        </div>

    </div>

</section>


<script>

    const salles = @json($salles);

    const salleSelect = document.getElementById('salle_id');

    const salleInfo = document.getElementById('salle-info');

    const salleMessage = document.getElementById('salle-message');

    const salleDescription = document.getElementById('salle-description');

    const salleCapacity = document.getElementById('salle-capacity');

    const salleCity = document.getElementById('salle-city');

    const salleAddress = document.getElementById('salle-address');

    const sallePrice = document.getElementById('salle-price');


    function formatNumber(value) {

        if (value === null || value === undefined || value === '') {
            return null;
        }

        return Number(value).toLocaleString('fr-FR');

    }


    function updateSalleInfo() {

        const salle = salles.find(
            s => s.id == salleSelect.value
        );

        if (!salle) {

            salleInfo.classList.add('hidden');

            salleMessage.classList.remove('hidden');

            return;
        }


        salleDescription.textContent =
            salle.description || 'Aucune description';


        salleCapacity.textContent =
            formatNumber(salle.capacity) ?? 'Non précisée';


        salleCity.textContent =
            salle.city || 'Non précisée';


        salleAddress.textContent =
            salle.address || 'Non précisée';


        sallePrice.textContent =
            formatNumber(salle.price) ?? 'Non précisé';


        salleMessage.classList.add('hidden');

        salleInfo.classList.remove('hidden');

    }


    salleSelect.addEventListener(
        'change',
        updateSalleInfo
    );


    if (salleSelect.value) {
        updateSalleInfo();
    }


    // ==============================
    // Vérification des dates et heures
    // ==============================

    const startDateInput =
        document.getElementById('start_date');

    const endDateInput =
        document.getElementById('end_date');

    const startTimeInput =
        document.getElementById('start_time');

    const endTimeInput =
        document.getElementById('end_time');

    const timeError =
        document.getElementById('time-error');


    function validateReservationDates() {

        if (!startDateInput.value || !endDateInput.value) {
            timeError.classList.add('hidden');
            return true;
        }


        // La date de fin ne peut pas être avant
        // la date de début.

        if (endDateInput.value < startDateInput.value) {

            timeError.textContent =
                'La date de fin doit être après ou égale à la date de début.';

            timeError.classList.remove('hidden');

            return false;
        }


        // Si les deux dates sont identiques,
        // l'heure de fin doit être après l'heure de début.

        if (
            startDateInput.value === endDateInput.value &&
            startTimeInput.value &&
            endTimeInput.value &&
            endTimeInput.value <= startTimeInput.value
        ) {

            timeError.textContent =
                "Pour une réservation le même jour, l'heure de fin doit être après l'heure de début.";

            timeError.classList.remove('hidden');

            return false;
        }


        timeError.classList.add('hidden');

        return true;
    }


    startDateInput.addEventListener(
        'change',
        validateReservationDates
    );

    endDateInput.addEventListener(
        'change',
        validateReservationDates
    );

    startTimeInput.addEventListener(
        'change',
        validateReservationDates
    );

    endTimeInput.addEventListener(
        'change',
        validateReservationDates
    );


    // Empêcher l'envoi si les dates/heures sont incorrectes

    const form =
        document.getElementById('reservation-form');

    const submitBtn =
        document.getElementById('submit-btn');

    const submitText =
        document.getElementById('submit-text');


    form.addEventListener(
        'submit',
        function (e) {

            if (!validateReservationDates()) {

                e.preventDefault();

                return;
            }

            submitBtn.disabled = true;

            submitText.textContent =
                'Enregistrement...';

        }
    );

</script>

@endsection