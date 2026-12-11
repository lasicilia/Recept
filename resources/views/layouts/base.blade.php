
<!DOCTYPE html>
<html lang="fr" data-theme-scope="{{ request()->routeIs('home') ? 'home' : 'app' }}">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <script>
        const defaultTheme = @json(request()->routeIs('client.dashboard') ? 'dark' : 'light');
        const savedTheme = localStorage.getItem('recept-theme');
        document.documentElement.classList.toggle(
            'dark',
            (savedTheme || defaultTheme) === 'dark'
        );
    </script>

    <title>RECEPT - Réservation de salles</title>

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet"/>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>

    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,container-queries"></script>

    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#6D28D9",
                        secondary: "#7C3AED",
                        "background-light": "#F9FAFB",
                        "background-dark": "#0F172A",
                    },
                    fontFamily: {
                        display: ["Plus Jakarta Sans", "sans-serif"],
                        sans: ["Plus Jakarta Sans", "sans-serif"],
                    },
                    borderRadius: {
                        DEFAULT: "12px",
                    },
                },
            },
        };
    </script>

    <style>
        body {
            font-family: "Plus Jakarta Sans", sans-serif;
        }

        .hero-gradient {
            background:
                linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.6)),
                url('https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=1920&q=80');

            background-size: cover;
            background-position: center;
        }

        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        html.dark[data-theme-scope="app"] {
            color-scheme: dark;
        }

        html[data-theme-scope="app"]:not(.dark) {
            color-scheme: light;
        }

        html.dark[data-theme-scope="app"] body {
            background-color: #0f172a;
            color: #e2e8f0;
        }

        html.dark[data-theme-scope="app"] body .bg-white:not([class*="dark:bg-"]),
        html.dark[data-theme-scope="app"] body .bg-gray-50:not([class*="dark:bg-"]),
        html.dark[data-theme-scope="app"] body .bg-slate-50:not([class*="dark:bg-"]),
        html.dark[data-theme-scope="app"] body .bg-gray-100:not([class*="dark:bg-"]),
        html.dark[data-theme-scope="app"] body .bg-slate-100:not([class*="dark:bg-"]) {
            background-color: #1e293b;
        }

        html.dark[data-theme-scope="app"] body .bg-green-100:not([class*="dark:bg-"]) {
            background-color: #052e16;
        }

        html.dark[data-theme-scope="app"] body .bg-red-100:not([class*="dark:bg-"]) {
            background-color: #450a0a;
        }

        html.dark[data-theme-scope="app"] body .bg-amber-100:not([class*="dark:bg-"]) {
            background-color: #451a03;
        }

        html.dark[data-theme-scope="app"] body .text-slate-900:not([class*="dark:text-"]),
        html.dark[data-theme-scope="app"] body .text-gray-900:not([class*="dark:text-"]),
        html.dark[data-theme-scope="app"] body .text-slate-800:not([class*="dark:text-"]),
        html.dark[data-theme-scope="app"] body .text-gray-800:not([class*="dark:text-"]) {
            color: #f1f5f9;
        }

        html.dark[data-theme-scope="app"] body .text-slate-700:not([class*="dark:text-"]),
        html.dark[data-theme-scope="app"] body .text-gray-700:not([class*="dark:text-"]),
        html.dark[data-theme-scope="app"] body .text-slate-600:not([class*="dark:text-"]),
        html.dark[data-theme-scope="app"] body .text-gray-600:not([class*="dark:text-"]) {
            color: #cbd5e1;
        }

        html.dark[data-theme-scope="app"] body .text-slate-500:not([class*="dark:text-"]),
        html.dark[data-theme-scope="app"] body .text-gray-500:not([class*="dark:text-"]),
        html.dark[data-theme-scope="app"] body .text-slate-400:not([class*="dark:text-"]),
        html.dark[data-theme-scope="app"] body .text-gray-400:not([class*="dark:text-"]) {
            color: #94a3b8;
        }

        html.dark[data-theme-scope="app"] body .text-green-700:not([class*="dark:text-"]) {
            color: #86efac;
        }

        html.dark[data-theme-scope="app"] body .text-red-700:not([class*="dark:text-"]) {
            color: #fca5a5;
        }

        html.dark[data-theme-scope="app"] body .text-amber-700:not([class*="dark:text-"]) {
            color: #fcd34d;
        }

        html.dark[data-theme-scope="app"] body .border:not([class*="dark:border-"]):not([class*="border-primary"]):not([class*="border-red-"]):not([class*="border-green-"]):not([class*="border-amber-"]) {
            border-color: #334155;
        }

        html.dark[data-theme-scope="app"] body .border-slate-100:not([class*="dark:border-"]),
        html.dark[data-theme-scope="app"] body .border-gray-100:not([class*="dark:border-"]),
        html.dark[data-theme-scope="app"] body .border-slate-200:not([class*="dark:border-"]),
        html.dark[data-theme-scope="app"] body .border-gray-200:not([class*="dark:border-"]),
        html.dark[data-theme-scope="app"] body .border-slate-300:not([class*="dark:border-"]),
        html.dark[data-theme-scope="app"] body .border-gray-300:not([class*="dark:border-"]) {
            border-color: #334155;
        }

        html.dark[data-theme-scope="app"] body input:not([type="checkbox"]):not([type="radio"]),
        html.dark[data-theme-scope="app"] body select,
        html.dark[data-theme-scope="app"] body textarea {
            color-scheme: dark;
            background-color: #1e293b;
            border-color: #475569;
            color: #f1f5f9;
        }

        html.dark[data-theme-scope="app"] body input::placeholder,
        html.dark[data-theme-scope="app"] body textarea::placeholder {
            color: #94a3b8;
        }

        html.dark[data-theme-scope="app"] body .card,
        html.dark[data-theme-scope="app"] body .alert,
        html.dark[data-theme-scope="app"] body .table {
            color: #e2e8f0;
            background-color: #1e293b;
            border-color: #334155;
        }

        html.dark[data-theme-scope="app"] body .table > :not(caption) > * > * {
            color: #e2e8f0;
            background-color: transparent;
            border-color: #334155;
        }
    </style>
</head>

<body class="font-sans bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 transition-colors duration-300">

    {{-- MENU PRINCIPAL : PAGE D'ACCUEIL UNIQUEMENT --}}
    @if(request()->routeIs('home'))

        <nav class="fixed top-0 left-0 right-0 z-50 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="flex justify-between items-center h-16">

                    {{-- LOGO --}}
                    <div class="flex items-center gap-2">
                        <div class="bg-primary p-1.5 rounded-lg">
                            <span class="material-icons-outlined text-white">
                                event_seat
                            </span>
                        </div>

                        <span class="text-xl font-bold tracking-tight text-primary">
                            RECEPT
                        </span>
                    </div>

                    {{-- LIENS DE NAVIGATION --}}
                    <div class="hidden md:flex items-center space-x-8">

                        <a href="{{ route('home') }}"
                           class="text-sm font-medium hover:text-primary transition-colors">
                            Accueil
                        </a>

                        <a href="{{ route('salle.index') }}"
                           class="text-sm font-medium hover:text-primary transition-colors">
                            Nos salles
                        </a>

                        <a href="{{ route('about') }}"
                           class="text-sm font-medium hover:text-primary transition-colors">
                            À propos
                        </a>

                        <a href="{{ route('contact') }}"
                           class="text-sm font-medium hover:text-primary transition-colors">
                            Contact
                        </a>

                    </div>

                    {{-- ACTIONS --}}
                    <div class="flex items-center gap-4">

                        <button
                            type="button"
                            class="p-2 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                            id="theme-toggle"
                            aria-label="Changer le thème">

                            <span class="material-icons-outlined text-xl dark:hidden">
                                dark_mode
                            </span>

                            <span class="material-icons-outlined text-xl hidden dark:block">
                                light_mode
                            </span>

                        </button>

                        @auth

                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf

                                <button
                                    type="submit"
                                    class="bg-primary text-white px-5 py-2 rounded-full text-sm font-semibold hover:bg-secondary transition-all shadow-md">
                                    Déconnexion
                                </button>
                            </form>

                        @else

                            <a href="{{ route('responsable.registration') }}"
                               class="text-sm font-medium text-primary hover:text-secondary transition-colors">
                                Inscrire ma salle
                            </a>

                            <a href="{{ route('login') }}"
                               class="bg-primary text-white px-5 py-2 rounded-full text-sm font-semibold hover:bg-secondary transition-all shadow-md">
                                Se connecter
                            </a>

                        @endauth

                    </div>

                </div>
            </div>
        </nav>

    @endif


    {{-- CONTENU DES PAGES --}}
    <main>
        @yield('content')
    </main>

    @unless(request()->routeIs('home', 'client.dashboard', 'responsable.dashboard'))
        <button
            type="button"
            id="theme-toggle"
            class="fixed right-5 top-5 z-[60] inline-flex h-12 w-12 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-700 shadow-lg transition hover:scale-105 hover:text-primary dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200"
            aria-label="Passer en mode sombre"
            title="Changer le thème">
            <span class="material-icons-outlined dark:hidden">dark_mode</span>
            <span class="material-icons-outlined hidden dark:inline">light_mode</span>
        </button>
    @endunless


    {{-- Les espaces de gestion gardent une présentation dédiée, sans pied de page public. --}}
    @unless(request()->routeIs('client.dashboard', 'responsable.dashboard'))

        <footer class="bg-slate-900 text-slate-300 pt-20 pb-10">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">

                    {{-- IDENTITÉ RECEPT --}}
                    <div>

                        <div class="flex items-center gap-2 mb-6">

                            <div class="bg-primary p-1.5 rounded-lg">
                                <span class="material-icons-outlined text-white">
                                    event_seat
                                </span>
                            </div>

                            <span class="text-xl font-bold tracking-tight text-white">
                                RECEPT
                            </span>

                        </div>

                        <p class="text-sm leading-relaxed mb-6">
                            Votre plateforme de réservation de salles de réception.
                            Trouvez l'espace idéal pour vos événements.
                        </p>

                    </div>

                    {{-- LIENS UTILES --}}
                    <div>

                        <h4 class="text-white font-bold mb-6">
                            Liens utiles
                        </h4>

                        <ul class="space-y-4 text-sm">

                            <li>
                                <a href="{{ route('home') }}"
                                   class="hover:text-primary transition-colors">
                                    Accueil
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('about') }}"
                                   class="hover:text-primary transition-colors">
                                    À propos
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('salle.index') }}"
                                   class="hover:text-primary transition-colors">
                                    Nos salles
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('contact') }}"
                                   class="hover:text-primary transition-colors">
                                    Contact
                                </a>
                            </li>

                        </ul>

                    </div>

                </div>

                <div class="pt-8 border-t border-slate-800 flex flex-col md:flex-row justify-between items-center gap-4 text-xs">

                    <p>
                        © {{ date('Y') }} RECEPT. Tous droits réservés.
                    </p>

                    <p>
                        Réservation de salles de réception.
                    </p>

                </div>

            </div>

        </footer>

    @endunless


    {{-- GESTION DU THÈME --}}
    <script>
        const themeToggle = document.getElementById('theme-toggle');

        if (themeToggle) {
            const html = document.documentElement;
            themeToggle.setAttribute(
                'aria-label',
                html.classList.contains('dark') ? 'Passer en mode clair' : 'Passer en mode sombre'
            );

            themeToggle.addEventListener('click', function () {
                const isDark = html.classList.toggle('dark');
                localStorage.setItem('recept-theme', isDark ? 'dark' : 'light');
                themeToggle.setAttribute(
                    'aria-label',
                    isDark ? 'Passer en mode clair' : 'Passer en mode sombre'
                );
            });
        }
    </script>

</body>
</html>
