@extends('layouts.base')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-20 mt-16">
        <div class="mb-6">
            <h1 class="text-3xl font-bold mb-2">{{ $salle->name }}</h1>
            <div class="flex flex-wrap items-center justify-between gap-4 text-sm">
                <div class="flex items-center gap-4">
                    <span class="flex items-center font-semibold"><span
                            class="material-icons-outlined text-sm mr-1">star</span> 4.92</span>
                    <span class="underline font-medium cursor-pointer">124 commentaires</span>
                    <span class="underline font-medium cursor-pointer">{{ $salle->city ?? 'Paris' }}, France</span>
                </div>
                <div class="flex items-center gap-4">
                    <button
                        class="flex items-center gap-2 underline font-medium hover:bg-slate-100 dark:hover:bg-slate-800 px-3 py-1 rounded-lg"><span
                            class="material-icons-outlined text-lg">ios_share</span> Partager</button>
                    <button
                        class="flex items-center gap-2 underline font-medium hover:bg-slate-100 dark:hover:bg-slate-800 px-3 py-1 rounded-lg"><span
                            class="material-icons-outlined text-lg">favorite_border</span> Enregistrer</button>
                </div>
            </div>
        </div>
        <div
            class="grid grid-cols-1 md:grid-cols-4 grid-rows-2 gap-3 h-[300px] md:h-[500px] rounded-2xl overflow-hidden mb-12 relative">
            @forelse($salle->image_urls as $index => $imageUrl)
                <div class="{{ $index === 0 ? 'md:col-span-2 md:row-span-2' : 'hidden md:block' }} overflow-hidden">
                    <img alt="{{ $salle->name }} - photo {{ $index + 1 }}"
                        class="w-full h-full object-cover hover:scale-105 transition-transform duration-500 cursor-pointer"
                        src="{{ $imageUrl }}" />
                </div>
            @empty
                <div class="col-span-full row-span-full overflow-hidden">
                    <img alt="{{ $salle->name }}"
                        class="w-full h-full object-cover"
                        src="https://via.placeholder.com/800x600" />
                </div>
            @endforelse
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-16">
            <div class="lg:col-span-2">
                <section class="border-b border-slate-200 dark:border-slate-800 pb-8 mb-8">
                    <div class="flex justify-between items-start">
                        <div>
                            <h2 class="text-2xl font-bold mb-1">Salle entière :
                                {{ $salle->categorie->name ?? 'Espace événementiel' }}
                            </h2>
                            <p class="text-primary font-semibold uppercase">
                                Gamme {{ strtoupper($salle->gamme ?? 'standard') }}
                            </p>
                            <p class="text-slate-600 dark:text-slate-400">Jusqu'à {{ $salle->capacity }} invités • 3 salons
                                • 4 sanitaires • 1 cuisine traiteur</p>
                        </div>
                        <div class="w-14 h-14 rounded-full bg-slate-200 dark:bg-slate-700 overflow-hidden">
                            <img alt="Avatar hôte" class="w-full h-full object-cover"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDnjS6OC8WFzT3LORwInd6uV_eoK4ps6bYxXum-iEJlULPX4647TF9S4EUoJt92Q1JHFcLIuxlaxdAvN22eFzX9vDhbnK2X5bP-xmtwneeLZgA2pztd9jRdx4-nAf_sJbNwoQ5vriX1WNNyWDht1WIHXEafGZofZ_hnNxJZt79wbXMjfmRkFig4Tuqdq39VsTdQdPyFE1wSyNPK0x6pmERIddSFJ4PmTZuATo1hixIpG3lN7BOB1bZvokcpYXW5Mxzq9wB-Q6uf9-0" />
                        </div>
                    </div>
                </section>
                <section class="border-b border-slate-200 dark:border-slate-800 pb-8 mb-8 space-y-6">
                    <div class="flex gap-6">
                        <span class="material-icons-outlined text-3xl mt-1">door_front</span>
                        <div>
                            <h4 class="font-bold">Arrivée autonome</h4>
                            <p class="text-slate-500 dark:text-slate-400">Vous pouvez accéder au logement en faisant appel
                                au personnel de l'immeuble.</p>
                        </div>
                    </div>
                    <div class="flex gap-6">
                        <span class="material-icons-outlined text-3xl mt-1">location_on</span>
                        <div>
                            <h4 class="font-bold">Emplacement idéal</h4>
                            <p class="text-slate-500 dark:text-slate-400">Les voyageurs qui ont séjourné ici au cours de la
                                dernière année ont adoré l'emplacement.</p>
                        </div>
                    </div>
                    <div class="flex gap-6">
                        <span class="material-icons-outlined text-3xl mt-1">workspace_premium</span>
                        <div>
                            <h4 class="font-bold">Toyin est Superhôte</h4>
                            <p class="text-slate-500 dark:text-slate-400">Les Superhôtes sont des hôtes expérimentés et très
                                bien notés.</p>
                        </div>
                    </div>
                </section>
                <div
                    class="bg-slate-50 dark:bg-slate-800/50 p-6 rounded-2xl mb-8 border border-slate-100 dark:border-slate-800">
                    <p class="text-sm">Certaines informations ont été traduites automatiquement. <span
                            class="underline font-bold cursor-pointer">Afficher le texte d'origine</span></p>
                </div>
                <section class="border-b border-slate-200 dark:border-slate-800 pb-12 mb-8">
                    <p class="leading-relaxed mb-6">
                        {{ $salle->description ?? "Bienvenue dans votre havre de paix ! Situé dans un quartier calme et sécurisé, ce magnifique espace allie confort, modernité et élégance pour vous offrir un événement inoubliable !" }}
                    </p>
                    <button class="flex items-center gap-1 font-bold underline">
                        Lire la suite <span class="material-icons-outlined text-sm">chevron_right</span>
                    </button>
                </section>
                <section class="pb-12 border-b border-slate-200 dark:border-slate-800 mb-12">
                    <h3 class="text-2xl font-bold mb-8">Ce que propose ce lieu</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4">
                        <div class="flex items-center gap-4"><span class="material-icons-outlined">wifi</span> Wi-Fi gratuit
                            haut débit</div>
                        <div class="flex items-center gap-4"><span class="material-icons-outlined">ac_unit</span>
                            Climatisation centrale</div>
                        <div class="flex items-center gap-4"><span class="material-icons-outlined">directions_car</span>
                            Parking gratuit sur place</div>
                        <div class="flex items-center gap-4"><span class="material-icons-outlined">surround_sound</span>
                            Système de sonorisation Pro</div>
                        <div class="flex items-center gap-4"><span class="material-icons-outlined">kitchen</span> Cuisine
                            équipée pour traiteur</div>
                        <div class="flex items-center gap-4"><span class="material-icons-outlined">security</span>
                            Vidéosurveillance 24h/24</div>
                    </div>
                    <button
                        class="mt-8 border border-slate-900 dark:border-slate-200 px-6 py-3 rounded-lg font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">Afficher
                        les 32 équipements</button>
                </section>
                <section>
                    <h3 class="text-2xl font-bold mb-8">Espaces disponibles</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="border border-slate-200 dark:border-slate-700 p-6 rounded-2xl">
                            <span class="material-icons-outlined text-4xl mb-4">groups</span>
                            <h4 class="font-bold mb-2">Grande Salle</h4>
                            <p class="text-sm text-slate-500">Capacité {{ $salle->capacity }} places assises. Scène
                                modulable et éclairage dynamique.</p>
                        </div>
                        <div class="border border-slate-200 dark:border-slate-700 p-6 rounded-2xl">
                            <span class="material-icons-outlined text-4xl mb-4">deck</span>
                            <h4 class="font-bold mb-2">Terrasse &amp; Jardin</h4>
                            <p class="text-sm text-slate-500">Espace extérieur pour cocktails (150 pers). Vue panoramique.
                            </p>
                        </div>
                    </div>
                </section>
            </div>
            <div class="relative">
                <div
                    class="sticky sticky-widget bg-white dark:bg-slate-800 p-6 border border-slate-200 dark:border-slate-700 rounded-3xl shadow-xl">
                    <div class="flex justify-between items-baseline mb-6">
                        <div>
                            <span class="text-2xl font-bold">{{ $salle->price }} €</span>
                            <span class="text-slate-500 text-sm"> / jour</span>
                        </div>
                        <div class="flex items-center text-sm font-semibold">
                            <span class="material-icons-outlined text-sm mr-1">star</span> 4.92 • <span
                                class="underline text-slate-500 font-normal ml-1">124 commentaires</span>
                        </div>
                    </div>
                    <div class="border border-slate-400 dark:border-slate-600 rounded-xl mb-4">
                        <div class="grid grid-cols-2 border-b border-slate-400 dark:border-slate-600">
                            <div class="p-3 border-r border-slate-400 dark:border-slate-600">
                                <label class="block text-[10px] font-extrabold uppercase tracking-tight">Date
                                    d'arrivée</label>
                                <input class="w-full border-none p-0 text-sm focus:ring-0 bg-transparent" type="date"
                                    value="{{ date('Y-m-d') }}" />
                            </div>
                            <div class="p-3">
                                <label class="block text-[10px] font-extrabold uppercase tracking-tight">Date de fin</label>
                                <input class="w-full border-none p-0 text-sm focus:ring-0 bg-transparent" type="date"
                                    value="{{ date('Y-m-d', strtotime('+2 days')) }}" />
                            </div>
                        </div>
                        <div class="p-3">
                            <label class="block text-[10px] font-extrabold uppercase tracking-tight">Invités</label>
                            <select class="w-full border-none p-0 text-sm focus:ring-0 bg-transparent">
                                <option>50 invités</option>
                                <option>100 invités</option>
                                <option>200 invités</option>
                                <option>300+ invités</option>
                            </select>
                        </div>
                    </div>
                    @php($bookedUntil = $salle->booked_until)
                    @if($bookedUntil)
                        <div class="mb-4 rounded-xl bg-red-100 p-4 text-center text-sm font-semibold text-red-800">
                            Cette salle est réservée jusqu'au
                            {{ \Illuminate\Support\Carbon::parse($bookedUntil)->format('d/m/Y') }}.
                            Elle sera de nouveau disponible le lendemain.
                        </div>
                        <button type="button" disabled
                                class="mb-4 block w-full cursor-not-allowed rounded-xl bg-slate-300 py-4 text-center font-bold text-slate-600">
                            Salle indisponible
                        </button>
                    @else
                        <a
                          href="{{ route('reservation.create', ['salle_id' => $salle->id]) }}"
                          class="mb-4 block w-full rounded-xl bg-primary py-4 text-center font-bold text-white shadow-lg transition-all hover:bg-violet-700 active:scale-[0.98]">
                          Réserver maintenant
                        </a>
                    @endif
                    <p class="text-center text-sm text-slate-500 mb-6">Aucun montant ne vous sera débité pour le moment</p>
                    <div class="space-y-4 text-sm">
                        <div class="flex justify-between">
                            <span class="underline">{{ $salle->price }} € x 2 jours</span>
                            <span>{{ $salle->price * 2 }} €</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="underline">Frais de ménage</span>
                            <span>150 €</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="underline">Frais de service Recept</span>
                            <span>360 €</span>
                        </div>
                        <hr class="border-slate-200 dark:border-slate-700" />
                        <div class="flex justify-between font-bold text-lg">
                            <span>Total</span>
                            <span>{{ ($salle->price * 2) + 150 + 360 }} €</span>
                        </div>
                    </div>
                </div>
                <div class="mt-6 flex justify-center">
                    <button
                        class="flex items-center gap-2 text-slate-400 text-sm font-medium hover:text-slate-600 transition-colors underline">
                        <span class="material-icons-outlined text-sm">flag</span>
                        Signaler cette annonce
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection