<!-- Inscription Utilisateur -->
<!DOCTYPE html>
<html lang="fr" data-theme-scope="app"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Inscription | Recept</title>
<script>
    const savedTheme = localStorage.getItem('recept-theme');
    document.documentElement.classList.toggle('dark', savedTheme === 'dark');
</script>
<script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet"/>
<script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#8B5CF6", // Purple accent
                        "background-light": "#f9fafb",
                        "background-dark": "#0f172a",
                    },
                    fontFamily: {
                        display: ["Inter", "sans-serif"],
                    },
                    borderRadius: {
                        DEFAULT: "0.75rem",
                    },
                },
            },
        };
        function toggleDarkMode() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('recept-theme', isDark ? 'dark' : 'light');
            const themeToggle = document.getElementById('theme-toggle');
            themeToggle.setAttribute(
                'aria-label',
                isDark ? 'Passer en mode clair' : 'Passer en mode sombre'
            );
        }
    </script>
<style>
        body { font-family: 'Inter', sans-serif; }
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen transition-colors duration-300">
<button id="theme-toggle" aria-label="Changer le thème" class="fixed top-6 right-6 z-50 p-2 bg-white dark:bg-slate-800 rounded-full shadow-lg border border-slate-200 dark:border-slate-700 hover:scale-110 transition-transform" onclick="toggleDarkMode()">
<span class="material-icons-round text-primary flex items-center justify-center dark:hidden">dark_mode</span>
<span class="material-icons-round hidden text-primary dark:flex">light_mode</span>
</button>
<main class="flex min-h-screen">
<section class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-slate-900">
<img alt="Magnificent reception hall decorated for a wedding" class="absolute inset-0 w-full h-full object-cover opacity-60" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDSWJv8IU6uVYiI4BaZRzuVda2WMv7Qo6w9QlN4MHPp9sOb66r8iroyLETPZv4seKx5kGW5dJWGjG_M9LQ8zEfpwOOA4rZXCP3jtFQZwZbWy46P5qCTJ_pXvOVrHXoFlCDenTcmqBMBNYMwXjPmF_4UcjkgGtQJjoNFjUdIA2mfhcC9hjYbSFGJ3gd-N7Sp_sWtklCLk41iGXOO25daQZctnusLqE4V1sPndUX9wvKF9Yhens8TP-_kuB1bOwvAwWTEn05EJa5k1Gs"/>
<div class="relative z-10 flex flex-col justify-between p-12 w-full">
<div class="flex items-center gap-2">
<div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center text-white shadow-lg">
<span class="material-icons-round">event_seat</span>
</div>
<span class="text-2xl font-bold text-white tracking-tight">Recept</span>
</div>
<div class="max-w-md">
<h1 class="text-5xl font-bold text-white mb-6 leading-tight">Créez des souvenirs inoubliables.</h1>
<p class="text-lg text-slate-200 mb-8">De mariages élégants en conférences professionnelles, trouvez l'espace idéal pour chaque moment de votre vie.</p>
<div class="flex gap-2">
<div class="w-8 h-1 bg-primary rounded-full"></div>
<div class="w-4 h-1 bg-white/30 rounded-full"></div>
<div class="w-4 h-1 bg-white/30 rounded-full"></div>
</div>
</div>
<div class="glass-effect p-6 rounded-2xl max-w-sm">
<div class="flex gap-1 text-yellow-400 mb-2">
<span class="material-icons-round text-sm">star</span>
<span class="material-icons-round text-sm">star</span>
<span class="material-icons-round text-sm">star</span>
<span class="material-icons-round text-sm">star</span>
<span class="material-icons-round text-sm">star</span>
</div>
<p class="text-white italic text-sm">"Le processus de réservation était incroyablement simple. Nous avons trouvé la salle de nos rêves en moins de 10 minutes."</p>
<p class="text-slate-300 text-xs mt-3 font-semibold">— Marc &amp; Sophie</p>
</div>
</div>
</section>
<section class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-12 lg:p-24 bg-white dark:bg-slate-900">
<div class="w-full max-w-md">
<div class="lg:hidden flex items-center gap-2 mb-8 justify-center">
<div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center text-white shadow-lg">
<span class="material-icons-round">event_seat</span>
</div>
<span class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">Recept</span>
</div>
<div class="mb-10 text-center lg:text-left">
<h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-2">Créer un compte</h2>
<p class="text-slate-500 dark:text-slate-400">Rejoignez-nous pour commencer à planifier votre prochain événement.</p>
</div>

<form action="{{ route('register') }}" class="space-y-6" method="POST">
    @csrf

    <div class="space-y-2">
        <label for="first_name">Prénom</label>
        <input class="w-full pl-4 pr-4 py-3 bg-slate-50 dark:bg-slate-800 rounded-xl dark:text-white"
               id="first_name" name="first_name" type="text"
               value="{{ old('first_name') }}" required>
        @error('first_name')
            <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <div class="space-y-2">
        <label for="last_name">Nom</label>
        <input class="w-full pl-4 pr-4 py-3 bg-slate-50 dark:bg-slate-800 rounded-xl dark:text-white"
               id="last_name" name="last_name" type="text"
               value="{{ old('last_name') }}" required>
        @error('last_name')
            <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <div class="space-y-2">
        <label for="phone">Téléphone</label>
        <input class="w-full pl-4 pr-4 py-3 bg-slate-50 dark:bg-slate-800 rounded-xl dark:text-white"
               id="phone" name="phone" type="tel"
               value="{{ old('phone') }}">
        @error('phone')
            <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <div class="space-y-2">
        <label for="email">Adresse e-mail</label>
        <input class="w-full pl-4 pr-4 py-3 bg-slate-50 dark:bg-slate-800 rounded-xl dark:text-white"
               id="email" name="email" type="email"
               value="{{ old('email') }}" required>
        @error('email')
            <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <div class="space-y-2">
        <label for="password">Mot de passe</label>
        <input class="w-full pl-4 pr-4 py-3 bg-slate-50 dark:bg-slate-800 rounded-xl dark:text-white"
               id="password" name="password" type="password"
               minlength="8" required>
        <p class="text-xs text-slate-500">Au moins 8 caractères.</p>
        @error('password')
            <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <button class="w-full bg-primary hover:bg-violet-600 text-white font-bold py-4 px-6 rounded-xl shadow-lg"
            type="submit">
        Créer mon compte
    </button>
</form>
<div class="relative my-10">
<div class="absolute inset-0 flex items-center">
<div class="w-full border-t border-slate-200 dark:border-slate-700"></div>
</div>
<div class="relative flex justify-center text-sm">
<span class="px-4 bg-white dark:bg-slate-900 text-slate-500">Ou s'inscrire avec</span>
</div>
</div>
<div class="grid grid-cols-2 gap-4">
<button class="flex items-center justify-center gap-2 px-4 py-3 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
<img alt="Google logo" class="w-5 h-5" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBDZYgPtx9c_yjwTyw7gOVaiN0SDZK8zPfJo0gr42AlOt89t4IGIhd18-HCdPsLatXveBN8PES8eru4Y-EkJnHkUZEy199OBsFiduj-4IwZBujZWGqscNez6SFmn9M4xHI1vGuLNNw7p-7dsONcn3CQN0ng2AyFNLYnEJ-hW_1EMc6UgavugeuqeWpwFUwSpsv_z00vNtyMUD28z8OkdNc0eq-fQyT-GjGmKKsUthhHrL2I-YKRRLTRGHOoIkoGcyTWYZb50xS2EcU"/>
<span class="text-sm font-medium text-slate-700 dark:text-slate-300">Google</span>
</button>
<button class="flex items-center justify-center gap-2 px-4 py-3 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
<img alt="LinkedIn logo" class="w-5 h-5" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCneF0DkXp7jmv3j3ucxG_F3ErwtX3xMlY-AuSDLLT8-eEZrKWhaaVqX_fqu0FLRXy_rQ1ngOWsArPYcQULsEPdZxLtMo3QeRoqB7KM8fQIKVre5FADVlYbmHgRzEn-gHM6gEGOpZIQHdMse3q8sEgmRRBC8n9fHdTGD1zDzJj41PYjaY7iF8bc3dA7u6LZ4TStnzAxO40xmcTy_R2ANbXdZzXdz2cA1-48fzNe5VulKHkjqwqsjk68yqnemQKndILOwccU4E7o2qE"/>
<span class="text-sm font-medium text-slate-700 dark:text-slate-300">LinkedIn</span>
</button>
</div>
<p class="mt-10 text-center text-sm text-slate-600 dark:text-slate-400">
                    Déjà membre ? 
                    <a class="text-primary font-bold hover:underline" href="{{ route('login') }}">Connectez-vous ici</a>
</p>
</div>
</section>
</main>

</body></html>
