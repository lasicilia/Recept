@extends('layouts.base')

@section('content')

<section class="py-24 bg-background-light dark:bg-background-dark min-h-screen">

    <div class="max-w-3xl mx-auto px-4">

        <h1 class="text-4xl font-bold mb-2">
            Modifier le responsable
        </h1>

        <p class="text-slate-500 mb-8">
            Modifiez les informations du responsable.
        </p>

        <div class="bg-white rounded-2xl shadow-sm border p-6">

            <form method="POST" action="{{ route('responsable.update', $responsable->id) }}">

                @csrf
                @method('PUT')

                <div class="mb-5">

                    <label for="name" class="block font-semibold mb-2">
                        Nom complet
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $responsable->name) }}"
                        class="w-full border rounded-xl p-3"
                        required
                    >

                    @error('name')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <div class="mb-5">

                    <label for="email" class="block font-semibold mb-2">
                        Adresse email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $responsable->email) }}"
                        class="w-full border rounded-xl p-3"
                        required
                    >

                    @error('email')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <div class="mb-6">

                    <label for="password" class="block font-semibold mb-2">
                        Nouveau mot de passe
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="w-full border rounded-xl p-3"
                    >

                    <p class="text-sm text-slate-500 mt-1">
                        Laissez vide si vous ne souhaitez pas modifier le mot de passe.
                    </p>

                    @error('password')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <div class="flex gap-3">

                    <button
                        type="submit"
                        class="px-6 py-3 rounded-xl bg-primary text-white font-bold"
                    >
                        Enregistrer les modifications
                    </button>

                    <a
                        href="{{ route('responsable.index') }}"
                        class="px-6 py-3 rounded-xl bg-slate-100 font-bold"
                    >
                        Annuler
                    </a>

                </div>

            </form>

        </div>

    </div>

</section>

@endsection