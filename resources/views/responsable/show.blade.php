@extends('layouts.base')

@section('content')

<section class="py-24 bg-background-light dark:bg-background-dark min-h-screen">

    <div class="max-w-3xl mx-auto px-4">

        <h1 class="text-4xl font-bold mb-2">
            Détails du responsable
        </h1>

        <p class="text-slate-500 mb-8">
            Informations du responsable sélectionné.
        </p>

        <div class="bg-white rounded-2xl shadow-sm border p-6">

            <div class="mb-5">

                <p class="text-sm text-slate-500">
                    Nom complet
                </p>

                <p class="text-xl font-bold">
                    {{ $responsable->name }}
                </p>

            </div>

            <div class="mb-6">

                <p class="text-sm text-slate-500">
                    Adresse email
                </p>

                <p class="text-lg">
                    {{ $responsable->email }}
                </p>

            </div>

            <div class="flex gap-3">

                <a
                    href="{{ route('responsable.edit', $responsable->id) }}"
                    class="px-6 py-3 rounded-xl bg-primary text-white font-bold"
                >
                    Modifier
                </a>

                <a
                    href="{{ route('responsable.index') }}"
                    class="px-6 py-3 rounded-xl bg-slate-100 font-bold"
                >
                    Retour
                </a>

            </div>

        </div>

    </div>

</section>

@endsection