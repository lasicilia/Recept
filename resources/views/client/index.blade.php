@extends('layouts.base')

@section('content')

<section class="py-24 bg-background-light dark:bg-background-dark min-h-screen">

    <div class="max-w-7xl mx-auto px-4">

        <div class="flex justify-between items-center mb-10">

            <div>
                <h1 class="text-4xl font-bold">
                    Nos clients
                </h1>

                <p class="text-slate-500 mt-2">
                    Retrouvez tous les clients enregistrés.
                </p>
            </div>

            <a
                href="{{ route('client.create') }}"
                class="px-5 py-3 rounded-xl bg-primary text-white font-bold"
            >
                + Nouveau client
            </a>

        </div>

        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-100 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">

            <table class="w-full">

                <thead class="bg-slate-100">

                    <tr>
                        <th class="p-4 text-left">Nom</th>
                        <th class="p-4 text-left">Email</th>
                        <th class="p-4 text-left">Actions</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($clients as $client)

                        <tr class="border-t">

                            <td class="p-4">
                                {{ $client->name }}
                            </td>

                            <td class="p-4">
                                {{ $client->email }}
                            </td>

                            <td class="p-4">

                                <div class="flex gap-2">

                                    <a
                                        href="{{ route('client.show', $client->id) }}"
                                        class="px-3 py-2 rounded-lg bg-primary/10 text-primary"
                                    >
                                        Voir
                                    </a>

                                    <a
                                        href="{{ route('client.edit', $client->id) }}"
                                        class="px-3 py-2 rounded-lg bg-slate-100"
                                    >
                                        Modifier
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('client.destroy', $client->id) }}"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            onclick="return confirm('Voulez-vous vraiment supprimer ce client ?')"
                                            class="px-3 py-2 rounded-lg bg-red-100 text-red-600"
                                        >
                                            Supprimer
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="p-8 text-center text-slate-500">
                                Aucun client enregistré.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</section>

@endsection