@extends('layouts.base')

@section('content')

<section class="py-24 bg-background-light dark:bg-background-dark min-h-screen">


<div class="max-w-5xl mx-auto px-4">

    {{-- Retour --}}
    <div class="mb-8">
        <a
            href="{{ route('reservation.index') }}"
            class="inline-flex items-center gap-2 text-primary font-semibold hover:underline"
        >
            ← Retour aux réservations
        </a>
    </div>

    {{-- En-tête --}}
    <div class="mb-8">
        <h1 class="text-3xl md:text-4xl font-bold text-slate-900 dark:text-white">
            Détails de la réservation
        </h1>

        <p class="text-slate-500 dark:text-slate-400 mt-2">
            Retrouvez ici toutes les informations concernant cette réservation.
        </p>
    </div>

    {{-- Message succès --}}
    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-primary/10 border border-primary/20 text-primary font-medium">
            {{ session('success') }}
        </div>
    @endif

    {{-- Carte principale --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">

        {{-- En-tête de la carte --}}
        <div class="px-6 py-5 border-b border-slate-200 dark:border-slate-800">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                <div>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">
                        Réservation #{{ $reservation->id }}
                    </h2>

                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                        Informations de votre réservation
                    </p>
                </div>

                {{-- Statut --}}
                <div>

                    @if($reservation->status === 'pending')

                        <span class="inline-flex items-center px-4 py-2 rounded-full bg-primary/10 text-primary text-sm font-bold">
                            En attente
                        </span>

                    @elseif($reservation->status === 'success')

                        <span class="inline-flex items-center px-4 py-2 rounded-full bg-primary/10 text-primary text-sm font-bold">
                            Acceptée
                        </span>

                    @elseif($reservation->status === 'failed')

                        <span class="inline-flex items-center px-4 py-2 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-sm font-bold">
                            Refusée
                        </span>

                    @elseif($reservation->status === 'en_cours')

                        <span class="inline-flex items-center px-4 py-2 rounded-full bg-primary/10 text-primary text-sm font-bold">
                            En cours
                        </span>

                    @else

                        <span class="inline-flex items-center px-4 py-2 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-sm font-bold">
                            {{ $reservation->status }}
                        </span>

                    @endif

                </div>

            </div>

        </div>

        {{-- Informations --}}
        <div class="p-6">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Date de début --}}
                <div class="p-5 rounded-xl bg-slate-50 dark:bg-slate-800/50">

                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-1">
                        Date de début
                    </p>

                    <p class="text-lg font-bold text-slate-900 dark:text-white">
                        {{ \Carbon\Carbon::parse($reservation->start_date ?? $reservation->date)->format('d/m/Y') }}
                    </p>

                </div>

                {{-- Date de fin --}}
                <div class="p-5 rounded-xl bg-slate-50 dark:bg-slate-800/50">

                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-1">
                        Date de fin
                    </p>

                    <p class="text-lg font-bold text-slate-900 dark:text-white">
                        {{ \Carbon\Carbon::parse($reservation->end_date ?? $reservation->date)->format('d/m/Y') }}
                    </p>

                </div>

                {{-- Heure de début --}}
                <div class="p-5 rounded-xl bg-slate-50 dark:bg-slate-800/50">

                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-1">
                        Heure de début
                    </p>

                    <p class="text-lg font-bold text-slate-900 dark:text-white">
                        {{ \Carbon\Carbon::parse($reservation->start_time)->format('H:i') }}
                    </p>

                </div>

                {{-- Heure de fin --}}
                <div class="p-5 rounded-xl bg-slate-50 dark:bg-slate-800/50">

                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-1">
                        Heure de fin
                    </p>

                    <p class="text-lg font-bold text-slate-900 dark:text-white">
                        {{ \Carbon\Carbon::parse($reservation->end_time)->format('H:i') }}
                    </p>

                </div>

                {{-- Client --}}
                <div class="p-5 rounded-xl bg-slate-50 dark:bg-slate-800/50">

                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-1">
                        Client
                    </p>

                    <p class="text-lg font-bold text-slate-900 dark:text-white">
                        {{ $reservation->client->name ?? 'Non renseigné' }}
                    </p>

                    @if($reservation->client)

                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                            {{ $reservation->client->email }}
                        </p>

                    @endif

                </div>

                {{-- Salle --}}
                <div class="p-5 rounded-xl bg-slate-50 dark:bg-slate-800/50">

                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-1">
                        Salle
                    </p>

                    <p class="text-lg font-bold text-slate-900 dark:text-white">
                        {{ $reservation->salle->name ?? 'Non renseignée' }}
                    </p>

                    @if($reservation->salle)

                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                            {{ $reservation->salle->city ?? 'Ville non précisée' }}
                        </p>

                    @endif

                </div>

                {{-- Responsable --}}
                <div class="p-5 rounded-xl bg-slate-50 dark:bg-slate-800/50 md:col-span-2">

                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-1">
                        Responsable
                    </p>

                    <p class="text-lg font-bold text-slate-900 dark:text-white">
                        {{ $reservation->responsable->name ?? 'Non attribué' }}
                    </p>

                </div>

            </div>

        </div>

    </div>

    {{-- Validation --}}
    @if($reservation->status === 'pending')

        <div class="mt-6 bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-6">

            <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-2">
                Validation de la réservation
            </h2>

            <p class="text-slate-500 dark:text-slate-400 mb-6">
                Cette réservation est actuellement en attente de validation.
            </p>

            <div class="flex flex-wrap gap-3">

                {{-- Accepter --}}
                <form
                    method="POST"
                    action="{{ route('reservation.accept', $reservation->id) }}"
                >

                    @csrf

                    <button
                        type="submit"
                        onclick="return confirm('Voulez-vous accepter cette réservation ?')"
                        class="px-6 py-3 rounded-xl bg-primary text-white font-bold hover:bg-violet-700 transition-all"
                    >
                        Accepter
                    </button>

                </form>

                {{-- Refuser --}}
                <form
                    method="POST"
                    action="{{ route('reservation.refuse', $reservation->id) }}"
                >

                    @csrf

                    <button
                        type="submit"
                        onclick="return confirm('Voulez-vous refuser cette réservation ?')"
                        class="px-6 py-3 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-200 font-bold hover:bg-slate-100 dark:hover:bg-slate-800 transition-all"
                    >
                        Refuser
                    </button>

                </form>

            </div>

        </div>

    @elseif($reservation->status === 'success')

        <div class="mt-6 bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-primary/20 p-6">

            <h2 class="text-lg font-bold text-primary">
                Réservation acceptée
            </h2>

            <p class="text-slate-500 dark:text-slate-400 mt-2">
                Cette réservation a été validée par le responsable.
            </p>

        </div>

    @elseif($reservation->status === 'failed')

        <div class="mt-6 bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-6">

            <h2 class="text-lg font-bold text-slate-700 dark:text-slate-200">
                Réservation refusée
            </h2>

            <p class="text-slate-500 dark:text-slate-400 mt-2">
                Cette réservation a été refusée par le responsable.
            </p>

        </div>

    @endif

    @if (session('error'))
        <div class="mt-6 rounded-xl bg-red-100 dark:bg-red-900/30 px-4 py-3 text-red-700 dark:text-red-300">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mt-6 rounded-xl bg-red-100 dark:bg-red-900/30 px-4 py-3 text-red-700 dark:text-red-300">
            {{ $errors->first() }}
        </div>
    @endif

    @if (auth()->user()->role === 'client' && $reservation->status === 'success')
        @php
            $nextInstallment = $reservation->next_installment_number;
            $pendingInstallment = $reservation->paiements->contains(
                fn ($payment) => $payment->payment_type === 'installment' && $payment->status === 'pending'
            );
            $cautionReserved = $reservation->paiements
                ->where('payment_type', 'caution')
                ->whereIn('status', ['pending', 'success'])
                ->sum('amount');
            $cautionRemaining = max(0, (float) ($reservation->salle->caution_amount ?? 0) - (float) $cautionReserved);
        @endphp

        @if ($reservation->installment_count !== null)
        <section class="mt-6 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6">
            <h2 class="text-xl font-bold text-slate-900 dark:text-white">Paiement de la location</h2>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                {{ $reservation->installmentCountForPayment() }} tranche(s), calculées selon le prix convenu.
                La première est due à la confirmation et toutes doivent être payées avant l’événement.
            </p>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                Réglé : {{ number_format((float) $reservation->total_paid, 0, ',', ' ') }} FCFA
                — Reste : {{ number_format((float) $reservation->remaining_amount, 0, ',', ' ') }} FCFA
            </p>

            @if ($nextInstallment && !$pendingInstallment)
                @php($installmentAmount = $reservation->installmentAmountInCents($nextInstallment) / 100)
                <form action="{{ route('paiements.store') }}" method="POST" class="mt-5 grid gap-4 md:grid-cols-3">
                    @csrf
                    <input type="hidden" name="reservation_id" value="{{ $reservation->id }}">
                    <input type="hidden" name="payment_type" value="installment">
                    <input type="hidden" name="amount" value="{{ number_format($installmentAmount, 2, '.', '') }}">
                    <div class="flex items-center text-sm font-semibold text-slate-700 dark:text-slate-200">
                        Tranche {{ $nextInstallment }}/{{ $reservation->installmentCountForPayment() }} :
                        {{ number_format($installmentAmount, 2, ',', ' ') }} FCFA
                    </div>
                    <select name="payment_method" required class="rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                        <option value="tmoney">TMoney</option>
                        <option value="flooz">Flooz</option>
                        <option value="cash">Espèces</option>
                    </select>
                    <button type="submit" class="rounded-xl bg-primary px-4 py-3 font-semibold text-white">
                        Déclarer le paiement
                    </button>
                </form>
                <p class="mt-2 text-xs text-slate-500">
                    Le versement sera enregistré en attente jusqu’à sa validation.
                </p>
            @elseif($pendingInstallment)
                <p class="mt-4 text-sm font-semibold text-amber-600">
                    Votre tranche est en attente de validation.
                </p>
            @else
                <p class="mt-4 text-sm font-semibold text-green-600">
                    Le prix de location est entièrement réglé.
                </p>
            @endif
        </section>
        @endif

        @if ($reservation->salle->requires_caution && $cautionRemaining > 0)
            <section class="mt-6 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white">Caution séparée</h2>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                    Montant restant : {{ number_format($cautionRemaining, 0, ',', ' ') }} FCFA.
                    La caution est distincte du prix de location.
                </p>
                <form action="{{ route('paiements.store') }}" method="POST" class="mt-5 grid gap-4 md:grid-cols-3">
                    @csrf
                    <input type="hidden" name="reservation_id" value="{{ $reservation->id }}">
                    <input type="hidden" name="payment_type" value="caution">
                    <input type="number" name="amount" min="0.01" max="{{ $cautionRemaining }}" step="0.01" required
                           placeholder="Montant versé" class="rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                    <select name="payment_method" required class="rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                        <option value="tmoney">TMoney</option>
                        <option value="flooz">Flooz</option>
                        <option value="cash">Espèces</option>
                    </select>
                    <button type="submit" class="rounded-xl border border-primary px-4 py-3 font-semibold text-primary">
                        Déclarer la caution
                    </button>
                </form>
            </section>
        @endif
    @endif

    @if ($reservation->paiements->isNotEmpty())
        <section class="mt-6 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6">
            <h2 class="text-xl font-bold text-slate-900 dark:text-white">Versements</h2>
            <div class="mt-4 space-y-3">
                @foreach ($reservation->paiements as $payment)
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 dark:border-slate-800 pb-3">
                        <div>
                            <span class="font-semibold">{{ number_format((float) $payment->amount, 2, ',', ' ') }} FCFA</span>
                            <span class="text-sm text-slate-500">
                                — @if($payment->payment_type === 'installment')
                                    Tranche {{ $payment->installment_number }}
                                  @elseif($payment->payment_type === 'caution')
                                    Caution
                                  @elseif($payment->payment_type === 'deposit')
                                    Acompte
                                  @else
                                    Solde
                                  @endif
                                — {{ $payment->payment_method }}
                            </span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-sm">{{ $payment->status === 'success' ? 'Validé' : ($payment->status === 'failed' ? 'Refusé' : 'En attente') }}</span>
                            @if (in_array(auth()->user()->role, ['admin', 'responsable'], true) && $payment->status === 'pending')
                                <form action="{{ route('paiements.updateStatus', $payment) }}" method="POST" class="flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <button name="status" value="success" class="rounded-lg bg-green-600 px-3 py-2 text-sm text-white">Valider</button>
                                    <button name="status" value="failed" class="rounded-lg bg-red-600 px-3 py-2 text-sm text-white">Refuser</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Actions --}}
    <div class="mt-6 flex flex-wrap gap-3">
        <a href="{{ route('reservation.index') }}"
           class="rounded-xl border border-slate-300 px-6 py-3 font-semibold text-slate-700 dark:border-slate-700 dark:text-slate-200">
            Retour aux réservations
        </a>
        @if (auth()->user()->role === 'client' && $reservation->status === 'pending')
            <form action="{{ route('reservation.cancel', $reservation->id) }}" method="POST">
                @csrf
                <button type="submit" class="rounded-xl border border-red-300 px-6 py-3 font-semibold text-red-600">
                    Annuler la demande
                </button>
            </form>
        @endif
    </div>

</div>

</section>

@endsection

